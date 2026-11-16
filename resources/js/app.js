const themeToggles = document.querySelectorAll('[data-theme-toggle]');

function updateThemeControls() {
    const isDark = document.documentElement.classList.contains('dark');

    themeToggles.forEach((toggle) => {
        toggle.setAttribute('aria-pressed', String(isDark));
        toggle.setAttribute('title', isDark ? 'Use light mode' : 'Use dark mode');
    });
}

themeToggles.forEach((toggle) => {
    toggle.addEventListener('click', () => {
        const isDark = document.documentElement.classList.toggle('dark');

        localStorage.setItem('theme', isDark ? 'dark' : 'light');
        updateThemeControls();
    });
});

updateThemeControls();
