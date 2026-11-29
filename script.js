document.addEventListener('DOMContentLoaded', () => {
    localStorage.removeItem('earl_portfolio_links_v1');

    const portraitImg = document.getElementById('portraitImg');
    const portraitFallback = document.getElementById('portraitFallback');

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
});