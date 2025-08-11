function navigateTo(page) {
    window.location.href = page;
}

function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.textContent = message;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.remove();
    }, 3000);
}

function setUserSession(userData) {
    localStorage.setItem('userSession', JSON.stringify(userData));
}

function getUserSession() {
    const session = localStorage.getItem('userSession');
    return session ? JSON.parse(session) : null;
}

function clearUserSession() {
    localStorage.removeItem('userSession');
}

async function checkAuth() {
    try {
        const response = await fetch('check-auth.php');
        const result = await response.json();
        if (!result.authenticated) {
            navigateTo('login.html');
            return false;
        }
        // Update welcome message with username
        const welcomeMessage = document.getElementById('welcomeMessage');
        if (welcomeMessage && result.username) {
            welcomeMessage.textContent = `Hello, ${result.username}`;
        }
        return true;
    } catch (error) {
        showToast('Error checking authentication', 'error');
        navigateTo('login.html');
        return false;
    }
}

async function logout() {
    try {
        const response = await fetch('logout.php', { method: 'POST' });
        const result = await response.json();
        if (result.success) {
            clearUserSession();
            localStorage.removeItem('lastSelection');
            showToast('Logged out successfully!');
            setTimeout(() => {
                navigateTo('index.html');
            }, 1000);
        } else {
            showToast('Logout failed', 'error');
        }
    } catch (error) {
        showToast('Error during logout', 'error');
    }
}

document.addEventListener('DOMContentLoaded', async function() {
    const protectedPages = ['evaluation.php', 'evaluation-form.html'];
    const currentPage = window.location.pathname.split('/').pop();
    
    if (protectedPages.includes(currentPage)) {
        await checkAuth();
    }
});

function setAnimationDelay(element, delay) {
    element.style.animationDelay = `${delay}s`;
}

function smoothScroll(target) {
    document.querySelector(target).scrollIntoView({
        behavior: 'smooth'
    });
}

function validateForm(formData, requiredFields) {
    for (const field of requiredFields) {
        if (!formData[field] || formData[field].trim() === '') {
            return { isValid: false, message: `${field} is required` };
        }
    }
    return { isValid: true };
}

function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function generateId() {
    return Date.now().toString(36) + Math.random().toString(36).substr(2);
}