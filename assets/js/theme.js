document.addEventListener('DOMContentLoaded', () => {
    // Lire un cookie
    function getCookie(name) {
        const value = `; ${document.cookie}`;
        const parts = value.split(`; ${name}=`);
        if (parts.length === 2) return parts.pop().split(';').shift();
        return null;
    }

    // Appliquer le thème depuis le cookie
    const theme = getCookie('theme');
    if (theme === 'dark') document.body.classList.add('dark');

    // Changer le thème et mettre à jour le cookie
    const btn = document.getElementById('toggle-theme');
    if (btn) {
        btn.addEventListener('click', () => {
            document.body.classList.toggle('dark');
            const isDark = document.body.classList.contains('dark');
            document.cookie = `theme=${isDark ? 'dark' : 'light'};path=/;max-age=${60*60*24*30}`;
        });
    }
});