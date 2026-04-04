/**
 * LIUX - Main JavaScript
 */

// Wait for DOM to be ready
document.addEventListener('DOMContentLoaded', function() {
    // Hide loading screen
    setTimeout(() => {
        const loadingScreen = document.getElementById('loading-screen');
        if (loadingScreen) {
            loadingScreen.classList.add('hidden');
        }
    }, 1500);

    // Initialize theme
    initTheme();
    
    // Initialize back to top button
    initBackToTop();
    
    // Initialize toast notifications
    initToast();
    
    // Initialize message badge
    if (typeof window.currentUser !== 'undefined') {
        updateMessageBadge();
        setInterval(updateMessageBadge, 30000); // Check every 30 seconds
    }
});

// Theme Management
function initTheme() {
    const themeToggle = document.getElementById('theme-toggle');
    const body = document.body;
    
    // Get saved theme or detect from system
    let theme = localStorage.getItem('liux_theme');
    
    if (!theme) {
        // Auto-detect from system preference
        theme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    }
    
    applyTheme(theme);
    
    if (themeToggle) {
        themeToggle.addEventListener('click', toggleTheme);
    }
}

function applyTheme(theme) {
    const body = document.body;
    body.setAttribute('data-theme', theme);
    body.classList.remove('light', 'dark', 'auto');
    body.classList.add(theme);
    localStorage.setItem('liux_theme', theme);
}

function toggleTheme() {
    const body = document.body;
    const currentTheme = body.getAttribute('data-theme');
    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
    applyTheme(newTheme);
}

// Back to Top Button
function initBackToTop() {
    const backToTop = document.getElementById('back-to-top');
    
    if (!backToTop) return;
    
    window.addEventListener('scroll', () => {
        if (window.pageYOffset > 300) {
            backToTop.classList.add('visible');
        } else {
            backToTop.classList.remove('visible');
        }
    });
    
    backToTop.addEventListener('click', () => {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
}

// Toast Notifications
let toastQueue = [];
let isShowingToast = false;

function initToast() {
    // Create toast container if not exists
    if (!document.getElementById('toast-container')) {
        const container = document.createElement('div');
        container.id = 'toast-container';
        document.body.appendChild(container);
    }
}

function showToast(message, type = 'info', duration = 4000) {
    const toast = { message, type, duration };
    toastQueue.push(toast);
    
    if (!isShowingToast) {
        showNextToast();
    }
}

function showNextToast() {
    if (toastQueue.length === 0) {
        isShowingToast = false;
        return;
    }
    
    isShowingToast = true;
    const toast = toastQueue.shift();
    displayToast(toast);
}

function displayToast(toast) {
    const container = document.getElementById('toast-container');
    const toastEl = document.createElement('div');
    toastEl.className = `toast ${toast.type}`;
    
    let icon = '';
    switch(toast.type) {
        case 'success': icon = '✓'; break;
        case 'error': icon = '✕'; break;
        case 'warning': icon = '⚠'; break;
        default: icon = 'ℹ';
    }
    
    toastEl.innerHTML = `
        <span class="toast-icon">${icon}</span>
        <span class="toast-message">${escapeHtml(toast.message)}</span>
    `;
    
    container.appendChild(toastEl);
    
    setTimeout(() => {
        toastEl.style.animation = 'slideIn 0.3s ease reverse';
        setTimeout(() => {
            toastEl.remove();
            showNextToast();
        }, 300);
    }, toast.duration);
}

// Utility Functions
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function formatTimeAgo(timestamp) {
    const now = new Date();
    const then = new Date(timestamp);
    const diff = Math.floor((now - then) / 1000);
    
    if (diff < 60) return 'Vừa xong';
    if (diff < 3600) return Math.floor(diff / 60) + ' phút trước';
    if (diff < 86400) return Math.floor(diff / 3600) + ' giờ trước';
    if (diff < 604800) return Math.floor(diff / 86400) + ' ngày trước';
    return then.toLocaleDateString('vi-VN');
}

// AJAX Helper
async function ajaxRequest(url, method = 'GET', data = null) {
    const options = {
        method: method,
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    };
    
    if (data && method !== 'GET') {
        options.body = JSON.stringify(data);
    }
    
    try {
        const response = await fetch(url, options);
        const result = await response.json();
        
        if (!response.ok) {
            throw new Error(result.error || 'Request failed');
        }
        
        return result;
    } catch (error) {
        console.error('AJAX Error:', error);
        showToast(error.message, 'error');
        throw error;
    }
}

// Form Validation
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function validateUsername(username) {
    const re = /^[a-zA-Z0-9_]{3,30}$/;
    return re.test(username);
}

function validatePassword(password) {
    return password.length >= 6;
}

// Message Badge Update
async function updateMessageBadge() {
    try {
        const response = await ajaxRequest('/api/messages/unread-count.php');
        const badge = document.getElementById('message-badge');
        const notifBadge = document.getElementById('notif-badge');
        
        if (badge && response.unread_count > 0) {
            badge.textContent = response.unread_count > 99 ? '99+' : response.unread_count;
            badge.style.display = 'inline-block';
            
            // Update favicon with badge
            updateFaviconBadge(response.unread_count);
        } else if (badge) {
            badge.style.display = 'none';
            updateFaviconBadge(0);
        }
        
        if (notifBadge && response.notif_count > 0) {
            notifBadge.textContent = notifBadge.unread_count > 99 ? '99+' : response.notif_count;
            notifBadge.style.display = 'inline-block';
        } else if (notifBadge) {
            notifBadge.style.display = 'none';
        }
    } catch (error) {
        // Silent fail
    }
}

// Favicon Badge
function updateFaviconBadge(count) {
    const canvas = document.createElement('canvas');
    const ctx = canvas.getContext('2d');
    const img = new Image();
    
    img.src = '/assets/images/favicon.png';
    img.onload = () => {
        canvas.width = 64;
        canvas.height = 64;
        
        ctx.drawImage(img, 0, 0, 64, 64);
        
        if (count > 0) {
            ctx.fillStyle = '#dc3545';
            ctx.beginPath();
            ctx.arc(48, 16, 20, 0, Math.PI * 2);
            ctx.fill();
            
            ctx.fillStyle = '#ffffff';
            ctx.font = 'bold 16px Arial';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText(count > 99 ? '99+' : count.toString(), 48, 16);
        }
        
        const link = document.querySelector("link[rel*='icon']");
        if (link) {
            link.href = canvas.toDataURL('image/png');
        }
    };
}

// Online Status
function updateOnlineStatus() {
    navigator.sendBeacon('/api/user/heartbeat.php');
}

// Send heartbeat every 30 seconds when page is visible
setInterval(() => {
    if (document.visibilityState === 'visible') {
        updateOnlineStatus();
    }
}, 30000);

// Handle visibility change
document.addEventListener('visibilitychange', () => {
    if (document.visibilityState === 'visible') {
        updateOnlineStatus();
        updateMessageBadge();
    }
});

// Export functions for global use
window.showToast = showToast;
window.ajaxRequest = ajaxRequest;
window.formatTimeAgo = formatTimeAgo;
window.validateEmail = validateEmail;
window.validateUsername = validateUsername;
window.validatePassword = validatePassword;
