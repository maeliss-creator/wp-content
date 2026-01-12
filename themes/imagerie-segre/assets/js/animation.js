window.addEventListener('DOMContentLoaded', () => {

    function isMobileDevice() {
        const touch = ('ontouchstart' in window || navigator.maxTouchPoints > 0);
        const smallScreen = window.matchMedia("(max-width: 768px)").matches;
        return touch && smallScreen;
    }

    if (!isMobileDevice()) {
        gsap.registerPlugin(ScrollTrigger);

        function showExamenImage(examenId) {
            const images = document.querySelectorAll('.examens__image');
            images.forEach(img => {
                if (img.id === examenId) {
                    if (!img.classList.contains('active')) {
                        gsap.to(img, {
                            autoAlpha: 1,
                            duration: 0.5,
                            onStart: () => img.classList.add('active')
                        });
                    }
                } else {
                    if (img.classList.contains('active')) {
                        gsap.to(img, {
                            autoAlpha: 0,
                            duration: 0.5,
                            onComplete: () => img.classList.remove('active')
                        });
                    }
                }
            });
        }

        function highlightExamen(activeSection) {
            document.querySelectorAll(".examens__item").forEach(section => {
                if (section === activeSection) {
                    gsap.to(section, { opacity: 1, duration: 0.3, overwrite: true });
                } else {
                    gsap.to(section, { opacity: 0.5, duration: 0.3, overwrite: true });
                }
            });
        }

        document.querySelectorAll(".examens__item").forEach(section => {
            const examenId = section.dataset.examen;

            ScrollTrigger.create({
                trigger: section,
                start: "top center",
                end: "bottom center",
                onEnter: () => {
                    showExamenImage(examenId);
                    highlightExamen(section);
                },
                onEnterBack: () => {
                    showExamenImage(examenId);
                    highlightExamen(section);
                }
            });
        });
    }

});
