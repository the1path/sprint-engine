/* Present the existing administrator warning in the native block editor. */
wp.domReady(function () {
    wp.data.dispatch('core/notices').createNotice('warning', sprintEngineParticipantNotice.message, {
        id: 'sprint-engine-participants',
        isDismissible: false,
        actions: [{label: sprintEngineParticipantNotice.label, url: sprintEngineParticipantNotice.url}]
    });
});
