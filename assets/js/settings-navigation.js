/* Best-effort support for legacy fragment-only participant bookmarks. */
(function () {
    'use strict';
    const navigation = document.querySelector('[data-participant-settings-url]');
    function legacyBookmark() {
        if (navigation && !new URLSearchParams(window.location.search).has('tab') && window.location.hash === '#sprint-engine-participants') {
            window.location.replace(navigation.dataset.participantSettingsUrl);
        }
    }
    window.addEventListener('hashchange', legacyBookmark);
    legacyBookmark();
})();
