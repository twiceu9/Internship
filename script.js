document.addEventListener('DOMContentLoaded', () => {
    const STORAGE_KEY = 'earl_portfolio_links_v1';
    const modal = document.getElementById('linksModal');
    const openModalBtn = document.getElementById('openModalBtn');
    const closeModalBtn = document.getElementById('closeModalBtn');
    const resetLinksBtn = document.getElementById('resetLinksBtn');
    const linksForm = document.getElementById('linksForm');
    const portraitImg = document.getElementById('portraitImg');
    const portraitFallback = document.getElementById('portraitFallback');

    const projectAnchors = document.querySelectorAll('[data-project-id]');
    const contactAnchors = document.querySelectorAll('[data-contact]');

    const defaultLinks = {};
    projectAnchors.forEach((anchor) => {
        defaultLinks[anchor.dataset.projectId] = anchor.getAttribute('href');
    });
    contactAnchors.forEach((anchor) => {
        defaultLinks[anchor.dataset.contact] = anchor.getAttribute('href');
    });

    if (portraitImg && portraitFallback) {
        const showFallback = () => {
            portraitImg.classList.add('is-hidden');
            portraitFallback.classList.add('is-visible');
        };
        portraitImg.addEventListener('error', showFallback);
        if (portraitImg.complete && portraitImg.naturalWidth === 0) {
            showFallback();
        }
    }

    function getSavedLinks() {
        try {
            const raw = localStorage.getItem(STORAGE_KEY);
            return raw ? JSON.parse(raw) : {};
        } catch (err) {
            return {};
        }
    }

    function applyLinks(linksMap) {
        projectAnchors.forEach((anchor) => {
            const key = anchor.dataset.projectId;
            if (linksMap[key]) {
                anchor.setAttribute('href', linksMap[key]);
            }
        });
        contactAnchors.forEach((anchor) => {
            const key = anchor.dataset.contact;
            if (linksMap[key]) {
                anchor.setAttribute('href', linksMap[key]);
            }
        });
    }

    function populateForm(linksMap) {
        const merged = { ...defaultLinks, ...linksMap };
        Object.keys(merged).forEach((key) => {
            const input = linksForm.elements.namedItem(key);
            if (input) {
                input.value = merged[key];
            }
        });
    }

    function openModal() {
        populateForm(getSavedLinks());
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
    }

    function closeModal() {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
    }

    applyLinks(getSavedLinks());

    openModalBtn.addEventListener('click', openModal);
    closeModalBtn.addEventListener('click', closeModal);

    modal.addEventListener('click', (event) => {
        if (event.target === modal) {
            closeModal();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && modal.classList.contains('is-open')) {
            closeModal();
        }
    });

    linksForm.addEventListener('submit', (event) => {
        event.preventDefault();
        const formData = new FormData(linksForm);
        const updated = {};
        formData.forEach((value, key) => {
            const trimmed = value.toString().trim();
            if (trimmed) {
                updated[key] = trimmed;
            }
        });
        localStorage.setItem(STORAGE_KEY, JSON.stringify(updated));
        applyLinks(updated);
        closeModal();
    });

    resetLinksBtn.addEventListener('click', () => {
        localStorage.removeItem(STORAGE_KEY);
        applyLinks(defaultLinks);
        populateForm(defaultLinks);
    });
});