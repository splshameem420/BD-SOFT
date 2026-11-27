document.addEventListener('DOMContentLoaded', function () {
    const menuBtn = document.getElementById('menuBtn');
    const drawerMenu = document.getElementById('drawerMenu');

    if (menuBtn && drawerMenu) {
        menuBtn.addEventListener('click', function (event) {
            event.stopPropagation();
            drawerMenu.classList.toggle('open');
            
            const icon = menuBtn.querySelector('i');
            if (icon) {
                if (drawerMenu.classList.contains('open')) {
                    icon.classList.remove('fa-bars');
                    icon.classList.add('fa-xmark');
                } else {
                    icon.classList.remove('fa-xmark');
                    icon.classList.add('fa-bars');
                }
            }
        });

        drawerMenu.addEventListener('click', function (event) {
            event.stopPropagation();
        });
    }

    document.addEventListener('click', function (event) {
        if (drawerMenu && drawerMenu.classList.contains('open')) {
            drawerMenu.classList.remove('open');
            if (menuBtn) {
                const icon = menuBtn.querySelector('i');
                if (icon) {
                    icon.classList.remove('fa-xmark');
                    icon.classList.add('fa-bars');
                }
            }
        }
    });
});

document.addEventListener('DOMContentLoaded', function () {
    // ইউআরএলের প্রথম সেগমেন্ট বের করা (যেমন: /windows/pcxxx থেকে 'windows' নেবে)
    const pathSegments = window.location.pathname.toLowerCase().split('/').filter(Boolean);
    const currentPlatform = pathSegments[0] || ''; 

    const platformLinks = document.querySelectorAll('.platform-nav .platform-link, .mobile-drawer .platform-link');

    platformLinks.forEach(link => {
        const href = link.getAttribute('href');
        if (!href) return;

        try {
            const urlObj = new URL(href, window.location.origin);
            const linkSegments = urlObj.pathname.toLowerCase().split('/').filter(Boolean);
            const linkPlatform = linkSegments[0] || '';

            if (currentPlatform && currentPlatform === linkPlatform) {
                link.classList.add('active');
            } else {
                link.classList.remove('active');
            }
        } catch (e) {
            console.error('URL parsing error:', e);
        }
    });
});
