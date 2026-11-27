(function () {
  const storageKey = 'eduflow-theme';
  const root = document.body;

  function applyTheme(theme) {
    const normalizedTheme = theme === 'dark' ? 'dark' : 'light';
    root.setAttribute('data-theme', normalizedTheme);
    localStorage.setItem(storageKey, normalizedTheme);
    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
      const isDark = normalizedTheme === 'dark';
      button.setAttribute('aria-label', isDark ? 'Switch to light mode' : 'Switch to dark mode');
      button.textContent = isDark ? '☀️ Light' : '🌙 Dark';
    });
  }

  const savedTheme = localStorage.getItem(storageKey);
  if (savedTheme) {
    applyTheme(savedTheme);
  } else {
    const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
    applyTheme(prefersDark ? 'dark' : 'light');
  }

  document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
      const nextTheme = document.body.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      applyTheme(nextTheme);
    });
  });
})();
