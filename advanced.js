
const themeToggle = document.getElementById("themeToggle");
const themeToggle2 = document.getElementById("themeToggle2");
const themeStatus = document.getElementById("themeStatus");

function updateTheme(theme) {
    document.documentElement.setAttribute("data-theme", theme);

    const isDark = theme === "dark";

    if (themeToggle) {
        themeToggle.textContent = isDark ? "☀️ Light Mode" : "🌙 Dark Mode";
        themeToggle.setAttribute(
            "aria-label",
            isDark ? "Switch to light theme" : "Switch to dark theme"
        );
        themeToggle.setAttribute("aria-pressed", String(isDark));
    }

    if (themeToggle2) {
        themeToggle2.textContent = isDark
            ? "Switch to Light Theme"
            : "Switch to Dark Theme";
    }

    if (themeStatus) {
        themeStatus.textContent = `Current Theme: ${isDark ? "Dark" : "Light"}`;
    }
}

function toggleTheme() {
    const currentTheme =
        document.documentElement.getAttribute("data-theme") || "light";

    updateTheme(currentTheme === "light" ? "dark" : "light");
}

if (themeToggle) {
    themeToggle.addEventListener("click", toggleTheme);
}

if (themeToggle2) {
    themeToggle2.addEventListener("click", toggleTheme);
}

// Set the initial theme
updateTheme(
    document.documentElement.getAttribute("data-theme") || "light"
);
