import './bootstrap';


document.addEventListener('DOMContentLoaded', function() {
    const userLinks = document.getElementById('user-links');
    if (window.AuthUser.isAuthenticated) {
        if (window.AuthUser.is_admin) {
            // Esconde todos los links si el usuario es admin
            userLinks.style.display = 'none';
        } else {
            // Mostrar solo "My Profile" y "Logout"
            document.querySelectorAll('#user-links a').forEach(link => {
                if (!link.href.includes('profile') && !link.href.includes('logout')) {
                    link.style.display = 'none';
                }
            });
        }
    } else {
        // Mostrar solo "Login" y "Register"
        document.querySelectorAll('#user-links a').forEach(link => {
            if (link.href.includes('profile') || link.href.includes('logout')) {
                link.style.display = 'none';
            }
        });
    }
});
