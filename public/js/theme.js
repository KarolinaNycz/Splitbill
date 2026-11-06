alert('Hello from theme.js');

const storageKey = 'theme';
const rootElement = document.documentElement;
const themeToggle = document.querySelector('.theme-toggle');
const colorSchemeQuery = window.matchMedia('(prefers-color-scheme: dark)');

function getCurrentTheme() {
    return rootElement.dataset.theme === 'dark' ? 'dark' : 'light';
}

function getSavedTheme() {
    try {
        const theme = localStorage.getItem(storageKey);
        return theme === 'light' || theme === 'dark' ? theme : null;
    } catch (error) {
        return null;
    }
}

function saveTheme(theme) {
    try {
        localStorage.setItem(storageKey, theme);
    } catch (error) {
        // Motyw nadal działa w bieżącym dokumencie.
    }
}

function syncThemeToggle() {
    if (!themeToggle) {
        return;
    }

    const isDark = getCurrentTheme() === 'dark';
    const label = isDark ? 'Włącz jasny motyw' : 'Włącz ciemny motyw';

    themeToggle.setAttribute('aria-pressed', String(isDark));
    themeToggle.setAttribute('aria-label', label);
    themeToggle.setAttribute('title', label);
}

function setTheme(theme, remember = true) {
    rootElement.dataset.theme = theme;

    if (remember) {
        saveTheme(theme);
    }

    syncThemeToggle();
}

themeToggle?.addEventListener('click', () => {
    setTheme(getCurrentTheme() === 'dark' ? 'light' : 'dark');
});

colorSchemeQuery.addEventListener('change', (event) => {
    if (getSavedTheme() !== null) {
        return;
    }

    setTheme(event.matches ? 'dark' : 'light', false);
});

syncThemeToggle();
