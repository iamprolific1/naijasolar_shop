(() => {
    const tabList = document.querySelector('.solar-package-tabs');
    if (!tabList) return;

    const tabs = Array.from(tabList.querySelectorAll('[role="tab"]'));

    const activateTab = (selectedTab, moveFocus = false) => {
        tabs.forEach((tab) => {
            const isSelected = tab === selectedTab;
            tab.setAttribute('aria-selected', String(isSelected));
            tab.tabIndex = isSelected ? 0 : -1;

            const panel = document.getElementById(tab.getAttribute('aria-controls'));
            if (panel) panel.hidden = !isSelected;
        });

        if (moveFocus) selectedTab.focus();
    };

    tabList.addEventListener('click', (event) => {
        const tab = event.target.closest('[role="tab"]');
        if (tab && tabs.includes(tab)) activateTab(tab);
    });

    tabList.addEventListener('keydown', (event) => {
        const currentIndex = tabs.indexOf(event.target.closest('[role="tab"]'));
        if (currentIndex < 0) return;

        let nextIndex;
        if (event.key === 'ArrowRight') nextIndex = (currentIndex + 1) % tabs.length;
        else if (event.key === 'ArrowLeft') nextIndex = (currentIndex - 1 + tabs.length) % tabs.length;
        else if (event.key === 'Home') nextIndex = 0;
        else if (event.key === 'End') nextIndex = tabs.length - 1;
        else return;

        event.preventDefault();
        activateTab(tabs[nextIndex], true);
    });
})();
