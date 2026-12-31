(() => {
    const section = document.getElementById('mood-collection');
    if (!section) return;
    const tabs = [...section.querySelectorAll('[data-mood]')];
    const panels = [...section.querySelectorAll('[data-mood-panel]')];
    function showMood(mood) {
        if (!tabs.some(tab => tab.dataset.mood === mood)) return;
        tabs.forEach(tab => {
            if (tab.dataset.mood === mood) tab.setAttribute('aria-current', 'true');
            else tab.removeAttribute('aria-current');
        });
        panels.forEach(panel => { panel.hidden = panel.dataset.moodPanel !== mood; });
    }
    tabs.forEach(tab => tab.addEventListener('click', event => {
        if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        event.preventDefault();
        showMood(tab.dataset.mood);
        history.pushState(null, '', tab.href);
    }));
    window.addEventListener('popstate', () => {
        const mood = new URL(location.href).searchParams.get('mood') || 'relaxing';
        showMood(mood);
    });
})();
