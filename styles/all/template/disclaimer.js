(() => {
    'use strict';
    const moveDisclaimer = () => {
        const warning = document.querySelector('.registration-disclaimer');
        const form = document.getElementById('agreement');
        if (warning && form && form.contains(warning)) {
            form.before(warning);
        }
    };
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', moveDisclaimer, { once: true });
    } else {
        moveDisclaimer();
    }
})();
