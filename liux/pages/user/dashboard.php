<?php
/**
 * LIUX - Home Page (Dashboard)
 */

require_once __DIR__ . '/../init.php';

if (!isLoggedIn()) {
    redirect(APP_URL . '/login');
}

$currentUser = getCurrentUser();
$pageTitle = 'Trang chủ';

$db = Database::getInstance()->getConnection();

// Get posts from user and friends
$posts = [];
try {
    $stmt = $db->prepare("
        SELECT p.*, u.username, u.full_name, u.avatar,
               (SELECT COUNT(*) FROM likes WHERE post_id = p.id) as like_count,
               (SELECT COUNT(*) FROM comments WHERE post_id = p.id) as comment_count,
               (SELECT id FROM likes WHERE post_id = p.id AND user_id = ?) as user_liked
        FROM posts p
        JOIN users u ON p.user_id = u.id
        WHERE p.user_id = ? 
           OR p.user_id IN (
               SELECT friend_id FROM friendships WHERE user_id = ? AND status = 'accepted'
           )
           OR p.privacy = 'public'
        ORDER BY p.created_at DESC
        LIMIT 20
    ");
    $stmt->execute([$currentUser['id'], $currentUser['id'], $currentUser['id']]);
    $posts = $stmt->fetchAll();
} catch (Exception $e) {
    error_log("Error fetching posts: " . $e->getMessage());
}

include __DIR__ . '/../includes/header.php';
?>

<div class="create-post-card">
    <div class="post-input-wrapper">
        <img src="<?= getAvatarUrl($currentUser['id'], $currentUser['avatar']) ?>" alt="Avatar" class="post-avatar">
        <textarea id="post-content" placeholder="Bạn đang nghĩ gì?" rows="3"></textarea>
    </div>
    <div class="post-actions">
        <div class="post-media-actions">
            <button class="media-btn" title="Thêm ảnh" onclick="triggerUpload('image')">
                <svg class="icon"><use href="#icon-image"></use></svg>
                <span>Ảnh</span>
            </button>
            <button class="media-btn" title="Thêm video" onclick="triggerUpload('video')">
                <svg class="icon"><use href="#icon-video"></use></svg>
                <span>Video</span>
            </button>
            <button class="media-btn" title="Thêm tệp" onclick="triggerUpload('file')">
                <svg class="icon"><use href="#icon-file"></use></svg>
                <span>Tệp</span>
            </button>
        </div>
        <button class="btn btn-primary" onclick="createPost()">Đăng</button>
    </div>
    <input type="file" id="media-upload" multiple accept="image/*,video/*,.pdf,.doc,.docx" style="display:none;">
</div>

<div id="posts-feed">
    <?php foreach ($posts as $post): ?>
    <article class="post-card" data-post-id="<?= $post['id'] ?>">
        <div class="post-header">
            <a href="<?= APP_URL ?>/profile/<?= $post['username'] ?>" class="post-author">
                <img src="<?= getAvatarUrl($post['user_id'], $post['avatar']) ?>" alt="Avatar">
                <div class="author-info">
                    <h4><?= sanitizeInput($post['full_name'] ?: $post['username']) ?></h4>
                    <span class="post-time"><?= timeAgo($post['created_at']) ?></span>
                </div>
            </a>
            <?php if ($post['user_id'] == $currentUser['id']): ?>
            <button class="post-menu" onclick="togglePostMenu(<?= $post['id'] ?>)">
                <svg class="icon"><use href="#icon-more"></use></svg>
            </button>
            <div class="post-menu-dropdown" id="menu-<?= $post['id'] ?>" style="display:none;">
                <button onclick="editPost(<?= $post['id'] ?>)">Sửa</button>
                <button onclick="deletePost(<?= $post['id'] ?>)">Xóa</button>
            </div>
            <?php endif; ?>
        </div>
        
        <?php if ($post['content']): ?>
        <div class="post-content">
            <p><?= nl2br(sanitizeInput($post['content'])) ?></p>
        </div>
        <?php endif; ?>
        
        <?php if ($post['media_urls']): ?>
        <div class="post-media">
            <?php 
            $media = json_decode($post['media_urls'], true);
            if ($media):
                foreach ($media as $item):
            ?>
            <?php if (in_array(pathinfo($item, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png', 'gif', 'webp'])): ?>
                <img src="<?= APP_URL ?>/uploads/posts/<?= basename($item) ?>" alt="Post image" loading="lazy">
            <?php elseif (in_array(pathinfo($item, PATHINFO_EXTENSION), ['mp4', 'avi', 'mov'])): ?>
                <video controls><source src="<?= APP_URL ?>/uploads/posts/<?= basename($item) ?>"></video>
            <?php else: ?>
                <a href="<?= APP_URL ?>/uploads/posts/<?= basename($item) ?>" target="_blank" class="file-link">
                    <svg class="icon"><use href="#icon-file"></use></svg> Tải xuống
                </a>
            <?php endif; ?>
            <?php endforeach; endif; ?>
        </div>
        <?php endif; ?>
        
        <div class="post-stats">
            <span class="likes-count"><?= $post['like_count'] ?> lượt thích</span>
            <span class="comments-count"><?= $post['comment_count'] ?> bình luận</span>
        </div>
        
        <div class="post-footer">
            <button class="action-btn <?= $post['user_liked'] ? 'liked' : '' ?>" onclick="toggleLike(<?= $post['id'] ?>)">
                <svg class="icon"><use href="#icon-like"></use></svg> Thích
            </button>
            <button class="action-btn" onclick="showComments(<?= $post['id'] ?>)">
                <svg class="icon"><use href="#icon-comment"></use></svg> Bình luận
            </button>
            <button class="action-btn">
                <svg class="icon"><use href="#icon-share"></use></svg> Chia sẻ
            </button>
        </div>
        
        <div class="comments-section" id="comments-<?= $post['id'] ?>" style="display:none;">
            <!-- Comments loaded via AJAX -->
        </div>
    </article>
    <?php endforeach; ?>
    
    <?php if (empty($posts)): ?>
    <div class="empty-state">
        <svg class="icon"><use href="#icon-home"></use></svg>
        <h3>Chưa có bài viết nào</h3>
        <p>Hãy là người đầu tiên đăng bài!</p>
    </div>
    <?php endif; ?>
</div>

<?php
$extraJS = '<script src="' . APP_URL . '/assets/js/posts.js"></script>';
include __DIR__ . '/../includes/footer.php';
?>
