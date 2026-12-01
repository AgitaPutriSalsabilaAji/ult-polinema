document.addEventListener('DOMContentLoaded', () => {
    const statusBadges = document.querySelectorAll('.status-status');
    statusBadges.forEach((el) => {
        const text = el.textContent.trim().toLowerCase();
        if (text.includes('diajukan')) {
            el.classList.add('status-diajukan');
        } else if (text.includes('disposisi') || text.includes('proses')) {
            el.classList.add('status-didisposisikan');
        } else if (text.includes('selesai')) {
            el.classList.add('status-selesai');
        } else if (text.includes('tolak')) {
            el.classList.add('status-ditolak');
        }
    });

    const ratingForm = document.querySelector('.dp-rating-form');

    if (ratingForm) {
        const starOptions = Array.from(ratingForm.querySelectorAll('.dp-star-option'));
        const updateStarVisualState = (activeValue) => {
            starOptions.forEach((starOption) => {
                const starValue = Number(starOption.dataset.value || 0);
                starOption.classList.toggle('is-active', starValue <= activeValue);
            });
        };

        const getSelectedRating = () => Number(ratingForm.querySelector('input[name="rating"]:checked')?.value || 0);

        const resetStarsToSelection = () => {
            updateStarVisualState(getSelectedRating());
        };

        starOptions.forEach((starOption) => {
            const input = starOption.querySelector('input');
            const starValue = Number(starOption.dataset.value || 0);

            starOption.addEventListener('mouseenter', () => {
                updateStarVisualState(starValue);
            });

            starOption.addEventListener('mouseleave', () => {
                resetStarsToSelection();
            });

            input?.addEventListener('change', () => {
                updateStarVisualState(starValue);
            });

            input?.addEventListener('invalid', (event) => {
                event.preventDefault();
                input.blur();
                resetStarsToSelection();
                document.getElementById('pantau-status-link')?.click();
            });
        });

        resetStarsToSelection();
    }

    const ratingKomentar = document.getElementById('rating-komentar');
    const ratingCounter = document.getElementById('rating-character-count');
    const ratingKomentarError = document.getElementById('rating-komentar-error');

    if (ratingKomentar && ratingCounter) {
        const updateRatingCounter = () => {
            ratingCounter.textContent = `${ratingKomentar.value.length}/500`;
        };

        ratingKomentar.addEventListener('input', () => {
            updateRatingCounter();

            if (ratingKomentarError && /\p{L}/u.test(ratingKomentar.value)) {
                ratingKomentarError.hidden = true;
            }
        });

        updateRatingCounter();
    }

    if (ratingForm && ratingKomentar && ratingKomentarError) {
        ratingForm.addEventListener('submit', (event) => {
            if (! /\p{L}/u.test(ratingKomentar.value)) {
                event.preventDefault();
                ratingKomentarError.hidden = false;
                ratingKomentar.focus();
            } else {
                ratingKomentarError.hidden = true;
            }
        });
    }

    const fileInput = document.querySelector('#dp-message-file');
    const fileName = document.querySelector('[data-file-name]');

    if (fileInput && fileName) {
        fileInput.addEventListener('change', () => {
            fileName.textContent = fileInput.files?.[0]?.name
                ?? 'PDF, JPG, PNG, DOC, DOCX; maks. 5 MB.';
        });
    }



    /* PERTAHANKAN POSISI SCROLL KOMUNIKASI */

    const komunikasiForm = document.getElementById('komunikasi-form');
    const komunikasiList = document.getElementById('komunikasi-history');

    if (komunikasiForm && komunikasiList) {
        const restoreKey = 'dp-komunikasi-restore';
        const scrollKey = 'dp-komunikasi-window-y';

        // Simpan posisi halaman sebelum pesan dikirim
        komunikasiForm.addEventListener('submit', function () {
            sessionStorage.setItem(restoreKey, 'true');
            sessionStorage.setItem(scrollKey, String(window.scrollY));
        });

        // Pulihkan posisi setelah halaman dimuat ulang
        if (sessionStorage.getItem(restoreKey) === 'true') {
            const savedScrollY = Number(
                sessionStorage.getItem(scrollKey) || 0
            );

            sessionStorage.removeItem(restoreKey);
            sessionStorage.removeItem(scrollKey);

            requestAnimationFrame(function () {
                requestAnimationFrame(function () {
                    window.scrollTo(0, savedScrollY);
                    komunikasiList.scrollTop = komunikasiList.scrollHeight;
                });
            });
        }
    }

    const pantauStatusLink = document.getElementById('pantau-status-link');

    const showRatingWarning = () => {
        const modalElement = document.getElementById('rating-required-modal');

        if (typeof window.Swal !== 'undefined') {
            window.Swal.fire({
                icon: 'warning',
                title: 'Penilaian Belum Diisi!',
                text: 'Mohon isi penilaian dan saran terlebih dahulu sebelum melanjutkan ke halaman Cek Status. Penilaian Anda membantu kami meningkatkan kualitas pelayanan.',
                confirmButtonText: 'Isi Penilaian',
                confirmButtonColor: '#302474',
                iconColor: '#f4b640',
                customClass: {
                    icon: 'rating-required-swal-icon'
                }
            });
        } else if (modalElement && typeof window.bootstrap !== 'undefined') {
            window.bootstrap.Modal.getOrCreateInstance(modalElement).show();
        }
    };

    if (pantauStatusLink) {
        pantauStatusLink.addEventListener('click', (event) => {
            if (pantauStatusLink.dataset.ratingRequired !== 'true') {
                return;
            }

            event.preventDefault();
            showRatingWarning();

            const selectedRating = ratingForm?.querySelector('input[name="rating"]:checked');

            if (! selectedRating) {
                ratingForm?.querySelector('input[name="rating"]')?.blur?.();
            } else if (! document.getElementById('rating-komentar')?.value.trim()) {
                document.getElementById('rating-komentar')?.focus();
            }
        });

        if (pantauStatusLink.dataset.sessionWarning === 'true') {
            showRatingWarning();
        }
    }
});
