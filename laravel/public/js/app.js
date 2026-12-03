if (typeof tailwind !== 'undefined') {
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    gorilla: '#DE5A17',
                    primary: '#DE5A17',
                    cocoa: '#4C1D10',
                    'burnt-orange': '#DE5A17',
                    burnt: '#DE5A17',
                    amber: '#FE9E32',
                    cyan: '#01CAFF',
                    red: '#E02E2E',
                    cream: '#FBE8C8',
                    caramel: '#7A3B1F',
                },
                fontFamily: {
                    poppins: ['"Poppins"', 'sans-serif'],
                    montserrat: ['"Montserrat"', 'sans-serif'],
                    roboto: ['"Roboto"', 'sans-serif'],
                    heading: ['"Poppins"', 'sans-serif'],
                    subheading: ['"Montserrat"', 'sans-serif'],
                    sans: ['"Roboto"', 'sans-serif'],
                    bricolage: ['"Poppins"', 'sans-serif'],
                },
                borderRadius: {
                    '2xl': '1rem',
                    '3xl': '1.5rem',
                    '4xl': '2rem',
                    '5xl': '2.5rem',
                }
            }
        }
    };
}

document.addEventListener('DOMContentLoaded', function () {
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');

    if (mobileMenuButton && mobileMenu) {
        mobileMenuButton.addEventListener('click', function () {
            mobileMenu.classList.toggle('hidden');
        });
    }

    const DEFAULT_IMAGE_FALLBACK = '/images/packaging-hero.png';

    document.querySelectorAll('img').forEach(function (img) {
        const src = img.getAttribute('src');
        if (!src || src.trim() === '' || src === window.location.href) {
            img.src = DEFAULT_IMAGE_FALLBACK;
        }

        img.addEventListener('error', function () {
            if (!this.dataset.fallbackApplied) {
                this.dataset.fallbackApplied = 'true';
                this.src = DEFAULT_IMAGE_FALLBACK;
            }
        });
    });

    function openModal(id) {
        const modal = document.getElementById(id);
        if (modal) {
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }
    }

    function closeModal(modal) {
        if (modal) {
            modal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }
    }

    document.querySelectorAll('[data-open-modal]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            openModal(this.dataset.openModal);
        });
    });

    document.querySelectorAll('[data-close-modal]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            closeModal(this.closest('.modal-backdrop'));
        });
    });

    document.querySelectorAll('.modal-backdrop').forEach(function (backdrop) {
        backdrop.addEventListener('click', function (e) {
            if (e.target === backdrop) {
                closeModal(backdrop);
            }
        });
    });

    document.querySelectorAll('[data-edit-trigger]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const modalId = this.dataset.editTrigger;
            const modal = document.getElementById(modalId);
            if (!modal) return;

            const form = modal.querySelector('form');
            if (form && this.dataset.action) {
                form.action = this.dataset.action;
                const actionInput = form.querySelector('input[name="_action"]');
                if (actionInput) {
                    actionInput.value = this.dataset.action;
                }
            }

            Object.keys(this.dataset).forEach(function (key) {
                if (key.startsWith('field')) {
                    const rawName = key.slice(5);
                    const fieldName = rawName.charAt(0).toLowerCase() + rawName.slice(1).replace(/[A-Z]/g, function (m) {
                        return '_' + m.toLowerCase();
                    });
                    const input = form.querySelector('[name="' + fieldName + '"]');
                    if (input) {
                        input.value = btn.dataset[key];
                    }
                }
            });

            openModal(modalId);
        });
    });

    document.querySelectorAll('[data-delete-trigger]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const modalId = this.dataset.deleteTrigger;
            const modal = document.getElementById(modalId);
            if (!modal) return;

            const form = modal.querySelector('form');
            if (form && this.dataset.action) {
                form.action = this.dataset.action;
            }

            const labelEl = modal.querySelector('[data-delete-label]');
            if (labelEl) {
                labelEl.textContent = this.dataset.label || 'item ini';
            }

            openModal(modalId);
        });
    });

    const autoOpenModal = document.querySelector('[data-auto-open-modal]');
    if (autoOpenModal) {
        const modalId = autoOpenModal.dataset.autoOpenModal;
        const modal = document.getElementById(modalId);
        if (modal) {
            const savedAction = autoOpenModal.dataset.autoAction;
            const form = modal.querySelector('form');
            if (form && savedAction) {
                form.action = savedAction;
            }
            openModal(modalId);
        }
    }
});
