/**
 * Session Timeout Manager
 * Timeout duration is set from the System Settings → Auto-logout Timeout.
 * PHP injects window.SESSION_TIMEOUT_MS via includeSessionTimeout() in helpers.php.
 */

(function () {
    const TIMEOUT_DURATION = window.SESSION_TIMEOUT_MS || 1800000; // fallback: 30 min
    let timeoutTimer;
    let lastActivity = Date.now();

    // Events that count as user activity
    const activityEvents = ['mousedown', 'mousemove', 'keypress', 'scroll', 'touchstart', 'click'];

    function resetTimer() {
        lastActivity = Date.now();
        clearTimeout(timeoutTimer);

        // Set new timeout
        timeoutTimer = setTimeout(() => {
            // Session expired - logout and redirect
            logoutUser();
        }, TIMEOUT_DURATION);
    }

    function logoutUser() {
        // Clear local session data
        sessionStorage.clear();

        // Redirect to logout — APP_BASE_URL is injected by PHP (see helpers.php includeSessionTimeout)
        window.location.href = (window.APP_BASE_URL || '') + '/logout?timeout=1';
    }

    // Initialize timeout on page load
    function init() {
        // Only run on authenticated pages (not on landing or login pages)
        const isAuthPage = !window.location.pathname.match(/\/(login|landing|\/?)$/);

        if (isAuthPage) {
            // Set up activity listeners
            activityEvents.forEach(event => {
                document.addEventListener(event, resetTimer, true);
            });

            // Start the timer
            resetTimer();

            // Optional: Show warning before timeout
            setTimeout(() => {
                const warningTime = TIMEOUT_DURATION - 10000; // 10 seconds before timeout
                setTimeout(() => {
                    console.log('Session will expire in 10 seconds due to inactivity');
                }, warningTime);
            }, 0);
        }
    }

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
