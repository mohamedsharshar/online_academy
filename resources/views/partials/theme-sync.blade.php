<script>
    (function () {
        if (window.__themeSyncInitialized) {
            return;
        }
        window.__themeSyncInitialized = true;

        const root = document.documentElement;

        const applyThemeClass = function (isDark) {
            root.classList.toggle('dark', isDark);
            root.classList.toggle('light', !isDark);
        };

        window.applyTheme = function () {
            const storedTheme = localStorage.getItem('theme');
            const isDark = storedTheme
                ? storedTheme === 'dark'
                : window.matchMedia('(prefers-color-scheme: dark)').matches;

            applyThemeClass(isDark);
            return isDark;
        };

        window.setTheme = function (theme) {
            const normalizedTheme = theme === 'dark' ? 'dark' : 'light';
            const isDark = normalizedTheme === 'dark';

            applyThemeClass(isDark);

            if (localStorage.getItem('theme') !== normalizedTheme) {
                localStorage.setItem('theme', normalizedTheme);
            }

            window.dispatchEvent(new CustomEvent('theme-changed', {
                detail: {
                    theme: normalizedTheme,
                    isDark,
                },
            }));

            return isDark;
        };

        window.toggleTheme = function () {
            return window.setTheme(root.classList.contains('dark') ? 'light' : 'dark');
        };

        window.applyTheme();

        document.addEventListener('livewire:navigated', window.applyTheme);

        window.addEventListener('storage', function (event) {
            if (event.key !== 'theme' || !event.newValue) {
                return;
            }

            const isDark = event.newValue === 'dark';
            applyThemeClass(isDark);

            window.dispatchEvent(new CustomEvent('theme-changed', {
                detail: {
                    theme: isDark ? 'dark' : 'light',
                    isDark,
                },
            }));
        });
    })();
</script>
