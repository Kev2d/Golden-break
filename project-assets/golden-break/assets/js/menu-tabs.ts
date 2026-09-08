class MenuTabs {
    private readonly root: HTMLElement;
    private readonly tabs: HTMLButtonElement[];
    private readonly panels: HTMLElement[];

    constructor(root: HTMLElement) {
        this.root = root;
        this.tabs = Array.from(root.querySelectorAll<HTMLButtonElement>('[data-menu-tab]'));
        this.panels = Array.from(root.querySelectorAll<HTMLElement>('[data-menu-panel]'));

        if (!this.tabs.length || !this.panels.length) {
            return;
        }

        this.tabs.forEach((tab, index) => {
            tab.addEventListener('click', () => this.activate(tab.dataset.menuTab || '', true));
            tab.addEventListener('keydown', (event) => this.handleKeydown(event, index));
        });

        window.addEventListener('popstate', () => this.activateFromHash(false));
        window.addEventListener('hashchange', () => this.activateFromHash(false));

        const matchedHash = this.activateFromHash(false);

        if (!matchedHash) {
            this.activate(this.tabs[0].dataset.menuTab || '', false);
        } else {
            window.requestAnimationFrame(() => {
                const activePanel = this.panels.find((panel) => !panel.hidden);
                activePanel?.scrollIntoView({ block: 'start' });
            });
        }
    }

    private activateFromHash(updateHash: boolean): boolean {
        const panelId = decodeURIComponent(window.location.hash.replace(/^#/, ''));

        if (!panelId || !this.panels.some((panel) => panel.id === panelId)) {
            return false;
        }

        this.activate(panelId, updateHash);
        return true;
    }

    private activate(panelId: string, updateHash: boolean, focus = false): void {
        const activeTab = this.tabs.find((tab) => tab.dataset.menuTab === panelId);
        const activePanel = this.panels.find((panel) => panel.id === panelId);

        if (!activeTab || !activePanel) {
            return;
        }

        this.tabs.forEach((tab) => {
            const isActive = tab === activeTab;
            tab.setAttribute('aria-selected', String(isActive));
            tab.tabIndex = isActive ? 0 : -1;
        });

        this.panels.forEach((panel) => {
            panel.hidden = panel !== activePanel;
        });

        if (updateHash && window.location.hash !== `#${panelId}`) {
            window.history.pushState(null, '', `#${panelId}`);
        }

        activeTab.scrollIntoView({
            behavior: updateHash ? 'smooth' : 'auto',
            block: 'nearest',
            inline: 'center',
        });

        if (focus) {
            activeTab.focus();
        }
    }

    private handleKeydown(event: KeyboardEvent, currentIndex: number): void {
        let nextIndex: number | null = null;

        if ('ArrowRight' === event.key || 'ArrowDown' === event.key) {
            nextIndex = (currentIndex + 1) % this.tabs.length;
        } else if ('ArrowLeft' === event.key || 'ArrowUp' === event.key) {
            nextIndex = (currentIndex - 1 + this.tabs.length) % this.tabs.length;
        } else if ('Home' === event.key) {
            nextIndex = 0;
        } else if ('End' === event.key) {
            nextIndex = this.tabs.length - 1;
        }

        if (null === nextIndex) {
            return;
        }

        event.preventDefault();
        const nextTab = this.tabs[nextIndex];
        this.activate(nextTab.dataset.menuTab || '', true, true);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll<HTMLElement>('[data-menu-tabs]').forEach((root) => new MenuTabs(root));
});
