(function () {
    'use strict';

    // Guard: hanya jalan di halaman profile
    if (!window.__SIPENDO_PROFILE__ || !document.getElementById('formProfile')) return;

    /* ── URL helpers ── */
    const urlUpdate        = window.__SIPENDO_PROFILE__.urlUpdate;
    const urlCheckUsername = window.__SIPENDO_PROFILE__.urlCheckUsername;
    const urlCheckEmail    = window.__SIPENDO_PROFILE__.urlCheckEmail;
    const csrfToken        = document.querySelector('meta[name="csrf-token"]').content;
    const currentUserId    = window.__SIPENDO_PROFILE__.userId;

    /* ── Elemen ── */
    const form             = document.getElementById('formProfile');
    const btnSave          = document.getElementById('btnSave');
    const spinnerSave      = document.getElementById('spinnerSave');
    const iconSave         = document.getElementById('iconSave');
    const alertBox         = document.getElementById('alertBox');

    const inputName        = document.getElementById('inputName');
    const inputUsername    = document.getElementById('inputUsername');
    const inputEmail       = document.getElementById('inputEmail');
    const inputPassword    = document.getElementById('inputPassword');
    const inputConfirm     = document.getElementById('inputPasswordConfirm');

    /* ── Alert helper ── */
    function showAlert(type, message) {
        const icon = type === 'success'
            ? '<i class="fa-solid fa-circle-check"></i>'
            : '<i class="fa-solid fa-circle-exclamation"></i>';
        alertBox.innerHTML = `<div class="alert-m3 ${type}">${icon}<span>${message}</span></div>`;
        alertBox.style.display = 'block';
        alertBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
    function clearAlert() {
        alertBox.style.display = 'none';
        alertBox.innerHTML = '';
    }

    /* ── Field state helpers ── */
    function setFieldFeedback(input, feedbackEl, state, message) {
        // state: 'ok' | 'error' | 'loading' | 'clear'
        input.classList.remove('field-ok', 'field-error');
        feedbackEl.className = 'field-feedback';
        feedbackEl.innerHTML = '';

        if (state === 'ok') {
            input.classList.add('field-ok');
            feedbackEl.classList.add('ok');
            feedbackEl.innerHTML = `<i class="fa-solid fa-circle-check" style="font-size:.7rem;"></i> ${message}`;
        } else if (state === 'error') {
            input.classList.add('field-error');
            feedbackEl.classList.add('error');
            feedbackEl.innerHTML = `<i class="fa-solid fa-circle-xmark" style="font-size:.7rem;"></i> ${message}`;
        } else if (state === 'loading') {
            feedbackEl.classList.add('loading');
            feedbackEl.innerHTML = `<span class="spinner-border spinner-border-sm" style="width:.75rem;height:.75rem;"></span> ${message}`;
        }
    }

    function clearInlineErrors() {
        ['errName', 'errUsername', 'errEmail', 'errPassword'].forEach(id => {
            const el = document.getElementById(id);
            if (el) { el.style.display = 'none'; el.textContent = ''; }
        });
        [inputName, inputUsername, inputEmail, inputPassword].forEach(el => {
            el.classList.remove('field-ok', 'field-error');
        });
    }

    /* ══════════════════════════════════════════
       AJAX POLLING — username
    ══════════════════════════════════════════ */
    let timerUsername = null;
    let statusUsername = null; // null=belum, true=ok, false=konflik

    inputUsername.addEventListener('input', function () {
        clearTimeout(timerUsername);
        const val = this.value.trim();
        const feedbackEl = document.getElementById('feedbackUsername');

        if (!val) {
            setFieldFeedback(this, feedbackEl, 'clear', '');
            statusUsername = null;
            return;
        }

        // Jika sama dengan nilai awal, langsung ok tanpa polling
        if (val === window.__SIPENDO_PROFILE__.username) {
            setFieldFeedback(this, feedbackEl, 'ok', 'Username tersedia.');
            statusUsername = true;
            return;
        }

        setFieldFeedback(this, feedbackEl, 'loading', 'Memeriksa username...');
        statusUsername = null;

        timerUsername = setTimeout(() => {
            fetch(`${urlCheckUsername}?username=${encodeURIComponent(val)}&exclude_id=${currentUserId}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            })
            .then(r => r.json())
            .then(data => {
                statusUsername = data.available;
                setFieldFeedback(
                    inputUsername,
                    feedbackEl,
                    data.available ? 'ok' : 'error',
                    data.message
                );
            })
            .catch(() => {
                setFieldFeedback(inputUsername, feedbackEl, 'clear', '');
                statusUsername = null;
            });
        }, 500);
    });

    /* ══════════════════════════════════════════
       AJAX POLLING — email
    ══════════════════════════════════════════ */
    let timerEmail = null;
    let statusEmail = null;

    inputEmail.addEventListener('input', function () {
        clearTimeout(timerEmail);
        const val = this.value.trim();
        const feedbackEl = document.getElementById('feedbackEmail');

        if (!val) {
            setFieldFeedback(this, feedbackEl, 'clear', '');
            statusEmail = null;
            return;
        }

        if (val === window.__SIPENDO_PROFILE__.email) {
            setFieldFeedback(this, feedbackEl, 'ok', 'Email tersedia.');
            statusEmail = true;
            return;
        }

        setFieldFeedback(this, feedbackEl, 'loading', 'Memeriksa email...');
        statusEmail = null;

        timerEmail = setTimeout(() => {
            fetch(`${urlCheckEmail}?email=${encodeURIComponent(val)}&exclude_id=${currentUserId}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            })
            .then(r => r.json())
            .then(data => {
                statusEmail = data.available;
                setFieldFeedback(
                    inputEmail,
                    feedbackEl,
                    data.available ? 'ok' : 'error',
                    data.message
                );
            })
            .catch(() => {
                setFieldFeedback(inputEmail, feedbackEl, 'clear', '');
                statusEmail = null;
            });
        }, 500);
    });

    /* ══════════════════════════════════════════
       REAL-TIME — konfirmasi password
    ══════════════════════════════════════════ */
    function checkConfirm() {
        const feedbackEl = document.getElementById('feedbackConfirm');
        const pwd     = inputPassword.value;
        const confirm = inputConfirm.value;

        if (!confirm) {
            setFieldFeedback(inputConfirm, feedbackEl, 'clear', '');
            return;
        }
        if (pwd === confirm) {
            setFieldFeedback(inputConfirm, feedbackEl, 'ok', 'Password cocok.');
        } else {
            setFieldFeedback(inputConfirm, feedbackEl, 'error', 'Konfirmasi password tidak cocok.');
        }
    }

    inputPassword.addEventListener('input', checkConfirm);
    inputConfirm.addEventListener('input', checkConfirm);

    /* ══════════════════════════════════════════
       TOGGLE SHOW/HIDE PASSWORD
    ══════════════════════════════════════════ */
    function bindToggle(btnId, inputEl, iconId) {
        document.getElementById(btnId).addEventListener('click', function () {
            const isPassword = inputEl.type === 'password';
            inputEl.type = isPassword ? 'text' : 'password';
            const icon = document.getElementById(iconId);
            icon.classList.toggle('fa-eye', !isPassword);
            icon.classList.toggle('fa-eye-slash', isPassword);
        });
    }
    bindToggle('togglePassword',        inputPassword, 'eyeIconPassword');
    bindToggle('togglePasswordConfirm', inputConfirm,  'eyeIconConfirm');

    /* ══════════════════════════════════════════
       SUBMIT VIA AJAX
    ══════════════════════════════════════════ */
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        clearAlert();
        clearInlineErrors();

        // Blokir jika polling konflik
        if (statusUsername === false) {
            const feedbackEl = document.getElementById('feedbackUsername');
            setFieldFeedback(inputUsername, feedbackEl, 'error', 'Username sudah digunakan akun lain.');
            inputUsername.focus();
            return;
        }
        if (statusEmail === false) {
            const feedbackEl = document.getElementById('feedbackEmail');
            setFieldFeedback(inputEmail, feedbackEl, 'error', 'Email sudah digunakan akun lain.');
            inputEmail.focus();
            return;
        }

        // Blokir jika konfirmasi password tidak cocok
        const pwd     = inputPassword.value;
        const confirm = inputConfirm.value;
        if (pwd && pwd !== confirm) {
            setFieldFeedback(
                inputConfirm,
                document.getElementById('feedbackConfirm'),
                'error',
                'Konfirmasi password tidak cocok.'
            );
            inputConfirm.focus();
            return;
        }

        // Loading state
        btnSave.disabled = true;
        spinnerSave.classList.remove('d-none');
        iconSave.classList.add('d-none');

        const formData = new FormData(form);
        // FormData tidak mengirim _method PUT otomatis dari hidden input di beberapa browser
        formData.set('_method', 'PUT');

        fetch(urlUpdate, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN':      csrfToken,
                'X-Requested-With':  'XMLHttpRequest',
                'Accept':            'application/json',
            },
            body: formData,
        })
        .then(r => r.json())
        .then(data => {
            btnSave.disabled = false;
            spinnerSave.classList.add('d-none');
            iconSave.classList.remove('d-none');

            if (data.success) {
                // Update tampilan nama di halaman
                document.getElementById('displayName').textContent  = data.name;
                document.getElementById('avatarInitial').textContent = data.name.charAt(0).toUpperCase();
                // Reset password field
                inputPassword.value = '';
                inputConfirm.value  = '';
                setFieldFeedback(inputConfirm, document.getElementById('feedbackConfirm'), 'clear', '');

                Swal.fire({
                    icon:             'success',
                    title:            'Berhasil Disimpan',
                    text:             data.message,
                    confirmButtonColor: '#1A6EE8',
                    confirmButtonText: 'Oke',
                    timer:            3000,
                    timerProgressBar: true,
                });
                clearAlert();
            } else if (data.errors) {
                // Tampilkan error per-field
                const map = {
                    name:     'errName',
                    username: 'errUsername',
                    email:    'errEmail',
                    password: 'errPassword',
                };
                Object.entries(data.errors).forEach(([field, messages]) => {
                    const errId = map[field];
                    if (errId) {
                        const el = document.getElementById(errId);
                        if (el) {
                            el.textContent = messages[0];
                            el.style.display = 'flex';
                        }
                    }
                });
                showAlert('error', 'Terdapat kesalahan pada formulir. Periksa kembali isian Anda.');
            } else {
                showAlert('error', data.message || 'Terjadi kesalahan. Coba lagi.');
            }
        })
        .catch(() => {
            btnSave.disabled = false;
            spinnerSave.classList.add('d-none');
            iconSave.classList.remove('d-none');
            showAlert('error', 'Terjadi kesalahan jaringan. Periksa koneksi Anda.');
        });
    });

})();