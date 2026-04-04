// Authentication helper functions

// Check if user is logged in
async function checkAuthStatus() {
    try {
        const response = await fetch('backend/check_auth.php');
        const data = await response.json();
        return data;
    } catch (error) {
        console.error('Auth check error:', error);
        return { logged_in: false, user: null };
    }
}

// Logout user
async function logout() {
    try {
        const response = await fetch('backend/logout.php', {
            method: 'POST'
        });
        const data = await response.json();
        if (data.success) {
            window.location.href = 'index.html';
        }
        return data;
    } catch (error) {
        console.error('Logout error:', error);
        return { success: false, message: 'Logout failed' };
    }
}

// Update navbar with auth links
function updateAuthLinks() {
    checkAuthStatus().then(authStatus => {
        const headerIcon = document.querySelector('.header-icon');
        if (!headerIcon) return;

        // Remove existing auth links if they exist
        const existingAuthLinks = document.getElementById('auth-links');
        if (existingAuthLinks) {
            existingAuthLinks.remove();
        }

        // Create auth links container
        const authLinksHTML = document.createElement('div');
        authLinksHTML.id = 'auth-links';
        authLinksHTML.style.cssText = `
            display: flex;
            gap: 15px;
            align-items: center;
            margin-left: 20px;
        `;

        if (authStatus.logged_in) {
            // User is logged in
            authLinksHTML.innerHTML = `
                <span style="color: white; font-weight: 500;">
                    Welcome, ${authStatus.user.username}
                </span>
                <a href="orders.html" style="
                    color: white;
                    text-decoration: none;
                    padding: 8px 15px;
                    background: transparent;
                    border: 1px solid white;
                    border-radius: 5px;
                    transition: all 0.3s;
                " onmouseover="this.style.background='white'; this.style.color='#bc9667'" onmouseout="this.style.background='transparent'; this.style.color='white'">
                    My Orders
                </a>
                <a href="#" onclick="logout(); return false;" style="
                    color: white;
                    text-decoration: none;
                    padding: 8px 15px;
                    background: #ff6b35;
                    border-radius: 5px;
                    transition: background 0.3s;
                " onmouseover="this.style.background='#e55a2b'" onmouseout="this.style.background='#ff6b35'">
                    Logout
                </a>
            `;
        } else {
            // User is not logged in
            authLinksHTML.innerHTML = `
                <a href="login.html" style="
                    color: white;
                    text-decoration: none;
                    padding: 8px 15px;
                    background: #ff6b35;
                    border-radius: 5px;
                    transition: background 0.3s;
                " onmouseover="this.style.background='#e55a2b'" onmouseout="this.style.background='#ff6b35'">
                    Login
                </a>
                <a href="register.html" style="
                    color: white;
                    text-decoration: none;
                    padding: 8px 15px;
                    background: #667eea;
                    border-radius: 5px;
                    transition: background 0.3s;
                " onmouseover="this.style.background='#5568d3'" onmouseout="this.style.background='#667eea'">
                    Register
                </a>
            `;
        }

        headerIcon.parentNode.insertBefore(authLinksHTML, headerIcon.nextSibling);
    });
}

// Initialize auth on page load
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', updateAuthLinks);
} else {
    updateAuthLinks();
}
