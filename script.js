document.addEventListener('DOMContentLoaded', () => {
    localStorage.removeItem('earl_portfolio_links_v1');

    const attachImageFallback = (imgElement, fallbackElement) => {
        if (!imgElement || !fallbackElement) {
            return;
        }

        const showFallback = () => {
            imgElement.classList.add('is-hidden');
            fallbackElement.classList.add('is-visible');
        };

        imgElement.addEventListener('error', showFallback);

        if (imgElement.complete && imgElement.naturalWidth === 0) {
            showFallback();
        }
    };

    attachImageFallback(
        document.getElementById('portraitImg'),
        document.getElementById('portraitFallback')
    );

    document.querySelectorAll('.project-preview').forEach((preview) => {
        attachImageFallback(
            preview.querySelector('.project-img'),
            preview.querySelector('.project-fallback')
        );
    });
});