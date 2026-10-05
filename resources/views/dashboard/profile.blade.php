@extends('dashboard.layouts.app')

@section('title', 'Profil Saya')

@push('styles')
<style>
    /* ── Profile card wrapper ── */
    .profile-card {
        background-color: #FFFFFF;
        border: 1px solid var(--md-outline-variant);
        border-radius: 20px;
        box-shadow: 0 1px 2px rgba(0,0,0,0.07), 0 2px 6px rgba(0,0,0,0.05);
        overflow: hidden;
    }

    /* ── Card header strip ── */
    .profile-card-header {
        background-color: var(--md-primary);
        padding: 32px 32px 56px;
        position: relative;
    }

    .profile-avatar-wrap {
        position: absolute;
        bottom: -36px;
        left: 32px;
    }

    .profile-avatar {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        background-color: var(--md-primary-container);
        color: var(--md-on-primary-container);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        font-weight: 700;
        border: 4px solid #FFFFFF;
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        user-select: none;
    }

    /* ── Card body ── */
    .profile-card-body {
        padding: 56px 32px 32px;
    }

    .profile-name {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--md-on-surface);
        line-height: 1.3;
        margin-bottom: 4px;
    }

    .profile-role-chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 10px;
        border-radius: 9999px;
        background-color: var(--md-primary-container);
        color: var(--md-on-primary-container);
        font-size: 0.74rem;
        font-weight: 600;
        letter-spacing: 0.3px;
        margin-bottom: 28px;
    }

    /* ── Divider ── */
    .profile-divider {
        height: 1px;
        background-color: var(--md-outline-variant);
        margin: 0 -32px 28px;
    }

    /* ── Section label ── */
    .section-label {
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        color: var(--md-on-surface-variant);
        margin-bottom: 16px;
    }

    /* ── M3 Field ── */
    .m3-field { margin-bottom: 18px; }

    .m3-field label {
        display: block;
        font-size: 0.8rem;
        font-weight: 500;
        color: var(--md-on-surface-variant);
        margin-bottom: 6px;
        letter-spacing: 0.1px;
    }

    .m3-field .field-wrap { position: relative; }

    .m3-field input {
        width: 100%;
        height: 50px;
        padding: 0 14px;
        border: 1.5px solid var(--md-outline-variant);
        border-radius: 8px;
        background-color: var(--md-surface-container);
        color: var(--md-on-surface);
        font-family: 'Roboto', sans-serif;
        font-size: 0.9375rem;
        outline: none;
        transition: border-color 0.18s ease, background-color 0.18s ease;
        box-shadow: none;
    }
    .m3-field input::placeholder { color: var(--md-outline); }
    .m3-field input:focus {
        border-color: var(--md-primary);
        border-width: 2px;
        background-color: #FFFFFF;
    }
    .m3-field input.has-trailing { padding-right: 46px; }

    /* trailing icon button */
    .m3-field .trailing-icon {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--md-on-surface-variant);
        cursor: pointer;
        font-size: 0.95rem;
        padding: 4px;
        border-radius: 50%;
        border: none;
        background: transparent;
        line-height: 1;
        transition: color 0.15s ease, background-color 0.15s ease;
    }
    .m3-field .trailing-icon:hover {
        color: var(--md-on-surface);
        background-color: var(--md-surface-container-high);
    }

    /* ── Inline feedback (below field) ── */
    .field-feedback {
        font-size: 0.78rem;
        margin-top: 5px;
        min-height: 18px;
        display: flex;
        align-items: center;
        gap: 5px;
        font-family: 'Roboto', sans-serif;
    }
    .field-feedback.ok      { color: #0A4F26; }
    .field-feedback.error   { color: var(--md-error); }
    .field-feedback.loading { color: var(--md-on-surface-variant); }

    /* border state helpers */
    .m3-field input.field-ok    { border-color: #1E6B45 !important; }
    .m3-field input.field-error { border-color: var(--md-error) !important; }

    /* ── Save button ── */
    .btn-save-profile {
        width: 100%;
        height: 48px;
        background-color: var(--md-primary);
        color: var(--md-on-primary);
        border: none;
        border-radius: 9999px;
        font-family: 'Roboto', sans-serif;
        font-size: 0.9rem;
        font-weight: 600;
        letter-spacing: 0.4px;
        cursor: pointer;
        transition: background-color 0.18s ease, box-shadow 0.18s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin-top: 8px;
    }
    .btn-save-profile:hover {
        background-color: #1562D4;
        box-shadow: 0 1px 3px rgba(0,0,0,0.18), 0 2px 8px rgba(26,110,232,0.25);
    }
    .btn-save-profile:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        box-shadow: none;
    }

    /* ── Alert strip ── */
    .alert-m3 {
        border-radius: 12px;
        padding: 13px 16px;
        font-size: 0.875rem;
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 20px;
    }
    .alert-m3.success {
        background-color: #C8F0D8;
        color: #0A4F26;
        border: 1px solid #86EFAC;
    }
    .alert-m3.error {
        background-color: #FFDAD6;
        color: #410002;
        border: 1px solid #FFB4AB;
    }
    .alert-m3 i { margin-top: 1px; flex-shrink: 0; }
</style>
@endpush

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6 col-xl-5">

        {{-- Alert dari flash session (non-AJAX fallback) --}}
        @if(session('success'))
        <div class="alert-m3 success mb-4">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
        </div>
        @endif

        {{-- Alert AJAX --}}
        <div id="alertBox" style="display:none;"></div>

        <div class="profile-card">
            {{-- Header strip --}}
            <div class="profile-card-header">
                <div class="profile-avatar-wrap">
                    <div class="profile-avatar" id="avatarInitial">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                </div>
            </div>

            {{-- Body --}}
            <div class="profile-card-body">
                <div class="profile-name" id="displayName">{{ $user->name }}</div>
                <div class="profile-role-chip">
                    <i class="fa-solid fa-shield-halved" style="font-size:0.65rem;"></i>
                    Administrator
                </div>

                <div class="profile-divider"></div>

                <form id="formProfile" novalidate>
                    @csrf
                    @method('PUT')

                    {{-- ── Informasi Akun ── --}}
                    <div class="section-label">Informasi Akun</div>

                    {{-- Nama --}}
                    <div class="m3-field">
                        <label for="inputName">Nama Lengkap <span style="color:var(--md-error)">*</span></label>
                        <div class="field-wrap">
                            <input type="text" id="inputName" name="name"
                                   value="{{ $user->name }}"
                                   placeholder="Masukkan nama lengkap"
                                   autocomplete="name">
                        </div>
                        <div class="field-feedback error" id="errName" style="display:none;"></div>
                    </div>

                    {{-- Username --}}
                    <div class="m3-field">
                        <label for="inputUsername">Username <span style="color:var(--md-error)">*</span></label>
                        <div class="field-wrap">
                            <input type="text" id="inputUsername" name="username"
                                   value="{{ $user->username }}"
                                   placeholder="Masukkan username"
                                   autocomplete="username">
                        </div>
                        <div class="field-feedback" id="feedbackUsername"></div>
                        <div class="field-feedback error" id="errUsername" style="display:none;"></div>
                    </div>

                    {{-- Email --}}
                    <div class="m3-field">
                        <label for="inputEmail">Email <span style="color:var(--md-error)">*</span></label>
                        <div class="field-wrap">
                            <input type="email" id="inputEmail" name="email"
                                   value="{{ $user->email }}"
                                   placeholder="Masukkan alamat email"
                                   autocomplete="email">
                        </div>
                        <div class="field-feedback" id="feedbackEmail"></div>
                        <div class="field-feedback error" id="errEmail" style="display:none;"></div>
                    </div>

                    <div class="profile-divider" style="margin-top:24px;"></div>

                    {{-- ── Ganti Password ── --}}
                    <div class="section-label">Ganti Password <span style="font-weight:400;text-transform:none;letter-spacing:0;font-size:0.74rem;">(kosongkan jika tidak ingin mengubah)</span></div>

                    {{-- Password baru --}}
                    <div class="m3-field">
                        <label for="inputPassword">Password Baru</label>
                        <div class="field-wrap">
                            <input type="password" id="inputPassword" name="password"
                                   class="has-trailing"
                                   placeholder="Minimal 8 karakter"
                                   autocomplete="new-password">
                            <button type="button" class="trailing-icon" id="togglePassword" aria-label="Tampilkan password">
                                <i class="fa-regular fa-eye" id="eyeIconPassword"></i>
                            </button>
                        </div>
                        <div class="field-feedback error" id="errPassword" style="display:none;"></div>
                    </div>

                    {{-- Konfirmasi password --}}
                    <div class="m3-field">
                        <label for="inputPasswordConfirm">Konfirmasi Password Baru</label>
                        <div class="field-wrap">
                            <input type="password" id="inputPasswordConfirm" name="password_confirmation"
                                   class="has-trailing"
                                   placeholder="Ulangi password baru"
                                   autocomplete="new-password">
                            <button type="button" class="trailing-icon" id="togglePasswordConfirm" aria-label="Tampilkan konfirmasi">
                                <i class="fa-regular fa-eye" id="eyeIconConfirm"></i>
                            </button>
                        </div>
                        {{-- Real-time feedback konfirmasi --}}
                        <div class="field-feedback" id="feedbackConfirm"></div>
                    </div>

                    <button type="submit" class="btn-save-profile" id="btnSave">
                        <span class="spinner-border spinner-border-sm d-none" id="spinnerSave"></span>
                        <i class="fa-solid fa-floppy-disk" id="iconSave"></i>
                        <span>Simpan Perubahan</span>
                    </button>

                </form>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    'use strict';

    /* ── URL helpers ── */
    const urlUpdate        = "{{ route('profile.update') }}";
    const urlCheckUsername = "{{ route('staff.checkUsername') }}";
    const urlCheckEmail    = "{{ route('staff.checkEmail') }}";
    const csrfToken        = document.querySelector('meta[name="csrf-token"]').content;
    const currentUserId    = "{{ $user->id }}";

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
        if (val === "{{ $user->username }}") {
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

        if (val === "{{ $user->email }}") {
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
</script>
@endpush
