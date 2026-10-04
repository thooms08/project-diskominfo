@extends('dashboard.layouts.app')

@section('title', 'Akun Staff')

@push('styles')
<style>
    /* ── M3 Filled button — tambah akun ── */
    #btnTambahAkun {
        background-color: #1A6EE8 !important;
        border: none !important;
        border-radius: 9999px !important;
        font-family: 'Roboto', sans-serif;
        font-weight: 500;
        font-size: 0.875rem;
        padding: 9px 20px;
        transition: background-color 0.18s ease, box-shadow 0.18s ease;
    }
    #btnTambahAkun:hover {
        background-color: #1562D4 !important;
        box-shadow: 0 1px 3px rgba(0,0,0,0.18), 0 2px 6px rgba(26,110,232,0.22);
    }

    /* ── M3 Nav Tabs ── */
    #tabStatus.nav-tabs { border-bottom: 2px solid #C3C7CF; }
    #tabStatus .nav-link {
        font-family: 'Roboto', sans-serif;
        font-weight: 500;
        font-size: 0.875rem;
        color: #43474E;
        border: none;
        border-bottom: 2px solid transparent;
        border-radius: 0;
        padding: 10px 18px;
        margin-bottom: -2px;
        transition: color 0.18s ease, border-color 0.18s ease;
        background: transparent;
    }
    #tabStatus .nav-link:hover { color: #1A6EE8; background: transparent; }
    #tabStatus .nav-link.active {
        color: #1A6EE8;
        border-bottom-color: #1A6EE8;
        background: transparent;
        font-weight: 600;
    }

    /* ── M3 Search field ── */
    #inputSearch {
        border: 1.5px solid #C3C7CF;
        background-color: #EAEEF5;
        border-radius: 9999px;
        font-family: 'Roboto', sans-serif;
        font-size: 0.875rem;
        padding-left: 14px;
        transition: border-color 0.18s ease, background-color 0.18s ease;
        box-shadow: none !important;
    }
    #inputSearch:focus {
        border-color: #1A6EE8;
        border-width: 2px;
        background-color: #FFFFFF;
        outline: none;
    }

    /* ── M3 Table (tabel staff) ── */
    #tabelStaff .table thead th {
        background-color: #EAEEF5;
        color: #43474E;
        font-size: 0.76rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1px solid #C3C7CF;
        padding: 12px 16px;
        font-family: 'Roboto', sans-serif;
    }
    #tabelStaff .table tbody td {
        padding: 13px 16px;
        vertical-align: middle;
        border-bottom: 1px solid #EAEEF5;
        font-family: 'Roboto', sans-serif;
        color: #1A1C1E;
        font-size: 0.9rem;
    }
    #tabelStaff .table tbody tr:last-child td { border-bottom: none; }
    #tabelStaff .table tbody tr:hover td { background-color: #F7F9FC; }

    /* ── M3 Status chip ── */
    .badge-status-active {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 3px 10px; border-radius: 9999px;
        background-color: #C8F0D8; color: #0A4F26;
        border: 1px solid #86EFAC;
        font-size: 0.74rem; font-weight: 600;
        font-family: 'Roboto', sans-serif;
    }
    .badge-status-inactive {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 3px 10px; border-radius: 9999px;
        background-color: #FFDAD6; color: #410002;
        border: 1px solid #FFB4AB;
        font-size: 0.74rem; font-weight: 600;
        font-family: 'Roboto', sans-serif;
    }

    /* ── M3 Avatar ── */
    .staff-avatar-sm {
        width: 34px; height: 34px;
        border-radius: 50%;
        background-color: #1A6EE8;
        color: #FFFFFF;
        font-size: 0.85rem;
        display: inline-flex;
        align-items: center; justify-content: center;
        flex-shrink: 0;
    }

    /* ── M3 Icon buttons — edit/delete ── */
    .btn-edit-staff {
        background-color: #D8E6FF; color: #001946;
        border: 1px solid #A8C4F4; border-radius: 9999px;
        padding: 5px 12px; font-size: 0.78rem;
        transition: background-color 0.18s ease;
    }
    .btn-edit-staff:hover { background-color: #BDD4FF; color: #001946; }
    .btn-hapus-staff {
        background-color: #FFDAD6; color: #410002;
        border: 1px solid #FFB4AB; border-radius: 9999px;
        padding: 5px 12px; font-size: 0.78rem;
        transition: background-color 0.18s ease;
    }
    .btn-hapus-staff:hover { background-color: #FFB4AB; color: #410002; }

    /* ── M3 Modal form controls ── */
    .modal .form-control, .modal .form-select {
        border: 1.5px solid #C3C7CF;
        background-color: #EAEEF5;
        border-radius: 8px;
        color: #1A1C1E;
        font-family: 'Roboto', sans-serif;
        font-size: 0.9375rem;
        box-shadow: none !important;
        transition: border-color 0.18s ease, background-color 0.18s ease;
    }
    .modal .form-control:focus, .modal .form-select:focus {
        border-color: #1A6EE8; border-width: 2px;
        background-color: #FFFFFF; outline: none;
    }
    .modal .form-label { font-family: 'Roboto', sans-serif; font-size: 0.82rem; font-weight: 500; color: #43474E; }
    .modal .btn-primary {
        background-color: #1A6EE8; border: none; border-radius: 9999px;
        font-family: 'Roboto', sans-serif; font-weight: 500;
        transition: background-color 0.18s ease;
    }
    .modal .btn-primary:hover { background-color: #1562D4; }
    .modal .btn-warning {
        background-color: #7B5800; border: none; color: #FFFFFF; border-radius: 9999px;
        font-family: 'Roboto', sans-serif; font-weight: 500;
    }
    .modal .btn-warning:hover { background-color: #6A4A00; color: #FFFFFF; }
    .modal .btn-secondary {
        background-color: #EAEEF5; border: 1px solid #C3C7CF; color: #43474E; border-radius: 9999px;
        font-family: 'Roboto', sans-serif; font-weight: 500;
    }
    .modal .btn-secondary:hover { background-color: #E0E4EC; color: #1A1C1E; }
    .modal-content { border-radius: 20px !important; border: none !important; }
    .modal-header { border-bottom: 1px solid #C3C7CF !important; padding: 20px 24px 16px !important; }
    .modal-footer { border-top: 1px solid #C3C7CF !important; padding: 16px 24px 20px !important; }

    /* username/email monospace chip */
    .username-chip {
        display: inline-block;
        background-color: #EAEEF5;
        color: #1A1C1E;
        border: 1px solid #C3C7CF;
        border-radius: 6px;
        padding: 2px 8px;
        font-size: 0.82rem;
        font-family: 'Roboto Mono', monospace;
    }
</style>
@endpush

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="fw-bold mb-1">Manajemen Akun Staff</h5>
        <p class="text-muted mb-0" style="font-size: 0.9rem;">Kelola akun staff yang dapat mengakses sistem.</p>
    </div>
    <button class="btn btn-primary d-flex align-items-center gap-2" id="btnTambahAkun">
        <i class="fa-solid fa-plus"></i> Akun
    </button>
</div>

<!-- Tab Aktif / Non-Aktif -->
<ul class="nav nav-tabs mb-3" id="tabStatus">
    <li class="nav-item">
        <button class="nav-link active" data-tab="active">
            <i class="fa-solid fa-circle-check me-1 text-success"></i> Aktif
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link" data-tab="non-active">
            <i class="fa-solid fa-circle-xmark me-1 text-danger"></i> Non-Aktif
        </button>
    </li>
</ul>

<!-- Pencarian -->
<div class="mb-3">
    <div class="input-group" style="max-width: 380px;">
        <span class="input-group-text bg-white border-end-0">
            <i class="fa-solid fa-magnifying-glass text-muted"></i>
        </span>
        <input type="text" id="inputSearch" class="form-control border-start-0"
               placeholder="Cari nama, username, atau email...">
    </div>
</div>

<!-- Area Tabel (diisi via AJAX) -->
<div id="tabelStaff">
    <div class="text-center py-5">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Memuat...</span>
        </div>
    </div>
</div>


{{-- ===================== MODAL TAMBAH AKUN ===================== --}}
<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="labelModalTambah" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="labelModalTambah">
                    <i class="fa-solid fa-user-plus me-2"></i> Tambah Akun Staff
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form id="formTambah" novalidate>
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="tambahNama" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="tambahNama" name="name" placeholder="Masukkan nama lengkap">
                        <div class="invalid-feedback" id="errTambahNama"></div>
                    </div>
                    <div class="mb-3">
                        <label for="tambahUsername" class="form-label fw-semibold">Username <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="tambahUsername" name="username" placeholder="Masukkan username">
                            <span class="input-group-text bg-white" id="ikonTambahUsername"></span>
                        </div>
                        <div class="form-text d-none" id="feedbackTambahUsername"></div>
                        <div class="invalid-feedback" id="errTambahUsername"></div>
                    </div>
                    <div class="mb-3">
                        <label for="tambahEmail" class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="email" class="form-control" id="tambahEmail" name="email" placeholder="Masukkan alamat email">
                            <span class="input-group-text bg-white" id="ikonTambahEmail"></span>
                        </div>
                        <div class="form-text d-none" id="feedbackTambahEmail"></div>
                        <div class="invalid-feedback" id="errTambahEmail"></div>
                    </div>
                    <div class="mb-3">
                        <label for="tambahPassword" class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="tambahPassword" name="password" placeholder="Minimal 8 karakter">
                            <button class="btn btn-outline-secondary toggle-password" type="button" data-target="tambahPassword">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>
                        <div class="invalid-feedback d-block" id="errTambahPassword"></div>
                    </div>
                    <div class="mb-3">
                        <label for="tambahPasswordConfirm" class="form-label fw-semibold">Konfirmasi Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="tambahPasswordConfirm" name="password_confirmation" placeholder="Ulangi password">
                            <button class="btn btn-outline-secondary toggle-password" type="button" data-target="tambahPasswordConfirm">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>
                        <div class="form-text d-none" id="feedbackTambahPasswordConfirm"></div>
                        <div class="invalid-feedback d-block" id="errTambahPasswordConfirm"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btnSimpanTambah">
                        <span class="spinner-border spinner-border-sm d-none me-1" id="spinnerTambah"></span>
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


{{-- ===================== MODAL EDIT AKUN ===================== --}}
<div class="modal fade" id="modalEdit" tabindex="-1" aria-labelledby="labelModalEdit" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="labelModalEdit">
                    <i class="fa-solid fa-user-pen me-2"></i> Edit Akun Staff
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form id="formEdit" novalidate>
                @csrf
                @method('PUT')
                <input type="hidden" id="editUserId">
                <div class="modal-body">
                    <!-- Preview info akun -->
                    <div class="alert alert-light border d-flex align-items-center gap-3 mb-4 p-3">
                        <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width: 44px; height: 44px; font-size: 1.3rem;">
                            <i class="fa-solid fa-user"></i>
                        </div>
                        <div>
                            <div class="fw-bold" id="previewNama">-</div>
                            <div class="text-muted" style="font-size:0.85rem;" id="previewEmail">-</div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="editNama" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="editNama" name="name">
                        <div class="invalid-feedback" id="errEditNama"></div>
                    </div>
                    <div class="mb-3">
                        <label for="editUsername" class="form-label fw-semibold">Username <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="editUsername" name="username">
                            <span class="input-group-text bg-white" id="ikonEditUsername"></span>
                        </div>
                        <div class="form-text d-none" id="feedbackEditUsername"></div>
                        <div class="invalid-feedback" id="errEditUsername"></div>
                    </div>
                    <div class="mb-3">
                        <label for="editEmail" class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="email" class="form-control" id="editEmail" name="email">
                            <span class="input-group-text bg-white" id="ikonEditEmail"></span>
                        </div>
                        <div class="form-text d-none" id="feedbackEditEmail"></div>
                        <div class="invalid-feedback" id="errEditEmail"></div>
                    </div>
                    <div class="mb-3">
                        <label for="editStatus" class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                        <select class="form-select" id="editStatus" name="status">
                            <option value="active">Aktif</option>
                            <option value="non-active">Non-Aktif</option>
                        </select>
                        <div class="invalid-feedback" id="errEditStatus"></div>
                    </div>
                    <hr>
                    <p class="text-muted mb-3" style="font-size: 0.85rem;">
                        <i class="fa-solid fa-circle-info me-1"></i>
                        Kosongkan kolom password jika tidak ingin menggantinya.
                    </p>
                    <div class="mb-3">
                        <label for="editPassword" class="form-label fw-semibold">Password Baru</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="editPassword" name="password" placeholder="Minimal 8 karakter">
                            <button class="btn btn-outline-secondary toggle-password" type="button" data-target="editPassword">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>
                        <div class="invalid-feedback d-block" id="errEditPassword"></div>
                    </div>
                    <div class="mb-3">
                        <label for="editPasswordConfirm" class="form-label fw-semibold">Konfirmasi Password Baru</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="editPasswordConfirm" name="password_confirmation" placeholder="Ulangi password baru">
                            <button class="btn btn-outline-secondary toggle-password" type="button" data-target="editPasswordConfirm">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>
                        <div class="form-text d-none" id="feedbackEditPasswordConfirm"></div>
                        <div class="invalid-feedback d-block" id="errEditPasswordConfirm"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning" id="btnSimpanEdit">
                        <span class="spinner-border spinner-border-sm d-none me-1" id="spinnerEdit"></span>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
(function () {
    'use strict';

    // --- State ---
    let activeTab   = 'active';
    let searchTimer = null;

    const urlSearch        = "{{ route('staff.search') }}";
    const urlStore         = "{{ route('staff.store') }}";
    const urlCheckUsername = "{{ route('staff.checkUsername') }}";
    const urlCheckEmail    = "{{ route('staff.checkEmail') }}";
    const csrfToken        = document.querySelector('meta[name="csrf-token"]')?.content ?? '';

    // Timer untuk debounce polling
    let timerTambahUsername = null;
    let timerTambahEmail    = null;
    let timerEditUsername   = null;
    let timerEditEmail      = null;

    // Flag valid hasil polling (mencegah submit jika masih konflik)
    let statusTambahUsername = null; // null = belum dicek, true = available, false = conflict
    let statusTambahEmail    = null;
    let statusEditUsername   = null;
    let statusEditEmail      = null;

    // --- Helpers URL ---
    function urlShow(id)    { return `/staff/${id}`; }
    function urlUpdate(id)  { return `/staff/${id}`; }
    function urlDestroy(id) { return `/staff/${id}`; }

    // --- Helper: tampilkan feedback inline ---
    function setFieldFeedback(inputId, ikonId, feedbackId, available, message) {
        const input    = document.getElementById(inputId);
        const ikon     = document.getElementById(ikonId);
        const feedback = document.getElementById(feedbackId);

        if (!input) return;

        input.classList.remove('is-valid', 'is-invalid');
        if (ikon)     ikon.innerHTML = '';
        if (feedback) { feedback.textContent = ''; feedback.classList.add('d-none'); }

        if (available === true) {
            input.classList.add('is-valid');
            if (ikon)     ikon.innerHTML = '<i class="fa-solid fa-circle-check text-success"></i>';
            if (feedback) {
                feedback.textContent = message;
                feedback.className   = 'form-text text-success';
            }
        } else if (available === false) {
            input.classList.add('is-invalid');
            if (ikon)     ikon.innerHTML = '<i class="fa-solid fa-circle-xmark text-danger"></i>';
            if (feedback) {
                feedback.textContent = message;
                feedback.className   = 'form-text text-danger';
            }
        } else {
            // Sedang memuat
            if (ikon) ikon.innerHTML = '<span class="spinner-border spinner-border-sm text-secondary"></span>';
        }
    }

    function clearFieldFeedback(inputId, ikonId, feedbackId) {
        const input    = document.getElementById(inputId);
        const ikon     = document.getElementById(ikonId);
        const feedback = document.getElementById(feedbackId);
        if (input)    input.classList.remove('is-valid', 'is-invalid');
        if (ikon)     ikon.innerHTML = '';
        if (feedback) { feedback.textContent = ''; feedback.classList.add('d-none'); }
    }

    // --- Helper: polling check ke server ---
    function pollingCheck(url, params, inputId, ikonId, feedbackId, onResult) {
        setFieldFeedback(inputId, ikonId, feedbackId, null, '');
        const query = new URLSearchParams(params);
        fetch(`${url}?${query}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
        })
        .then(res => res.json())
        .then(data => {
            setFieldFeedback(inputId, ikonId, feedbackId, data.available, data.message);
            if (onResult) onResult(data.available);
        })
        .catch(() => {
            clearFieldFeedback(inputId, ikonId, feedbackId);
            if (onResult) onResult(null);
        });
    }

    // --- Helper: cek konfirmasi password real-time ---
    function cekKonfirmasiPassword(passwordId, confirmId, feedbackId) {
        const pwd     = document.getElementById(passwordId)?.value ?? '';
        const confirm = document.getElementById(confirmId);
        const feedback = document.getElementById(feedbackId);
        if (!confirm || !feedback) return;

        const confirmVal = confirm.value;

        confirm.classList.remove('is-valid', 'is-invalid');
        feedback.classList.add('d-none');
        feedback.textContent = '';

        if (confirmVal === '') return; // belum diisi, tidak perlu feedback

        if (pwd === confirmVal) {
            confirm.classList.add('is-valid');
            feedback.textContent = 'Password cocok.';
            feedback.className   = 'form-text text-success';
        } else {
            confirm.classList.add('is-invalid');
            feedback.textContent = 'Konfirmasi password tidak cocok.';
            feedback.className   = 'form-text text-danger';
        }
    }

    // --- Helpers error form ---
    function clearErrors(formId) {
        document.querySelectorAll(`#${formId} .form-control, #${formId} .form-select`).forEach(el => {
            el.classList.remove('is-invalid', 'is-valid');
        });
        document.querySelectorAll(`#${formId} .invalid-feedback`).forEach(el => {
            el.textContent = '';
        });
    }

    function setErrors(errors, prefix) {
        Object.entries(errors).forEach(([field, messages]) => {
            const key   = prefix + field.charAt(0).toUpperCase() + field.slice(1);
            const input = document.getElementById(key);
            const errEl = document.getElementById('err' + prefix.charAt(0).toUpperCase() + prefix.slice(1) + field.charAt(0).toUpperCase() + field.slice(1));
            if (input)  input.classList.add('is-invalid');
            if (errEl)  errEl.textContent = messages[0];
        });
    }

    // --- Muat Tabel ---
    function muatTabel() {
        const keyword = document.getElementById('inputSearch').value;
        const params  = new URLSearchParams({ tab: activeTab, search: keyword });

        fetch(`${urlSearch}?${params}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.text())
        .then(html => {
            document.getElementById('tabelStaff').innerHTML = html;
            bindTabelEvents();
        })
        .catch(() => {
            document.getElementById('tabelStaff').innerHTML =
                '<div class="alert alert-danger">Gagal memuat data. Coba muat ulang halaman.</div>';
        });
    }

    function bindTabelEvents() {
        document.querySelectorAll('.btn-edit-staff').forEach(btn => {
            btn.addEventListener('click', function () {
                bukaModalEdit(this.dataset.id);
            });
        });
        document.querySelectorAll('.btn-hapus-staff').forEach(btn => {
            btn.addEventListener('click', function () {
                konfirmasiHapus(this.dataset.id, this.dataset.nama);
            });
        });
    }

    // --- Tab ---
    document.querySelectorAll('#tabStatus .nav-link').forEach(tab => {
        tab.addEventListener('click', function () {
            document.querySelectorAll('#tabStatus .nav-link').forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            activeTab = this.dataset.tab;
            muatTabel();
        });
    });

    // --- Pencarian dengan debounce ---
    document.getElementById('inputSearch').addEventListener('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(muatTabel, 350);
    });

    // =========================================================
    // MODAL TAMBAH
    // =========================================================

    document.getElementById('btnTambahAkun').addEventListener('click', function () {
        clearErrors('formTambah');
        clearFieldFeedback('tambahUsername', 'ikonTambahUsername', 'feedbackTambahUsername');
        clearFieldFeedback('tambahEmail',    'ikonTambahEmail',    'feedbackTambahEmail');
        clearFieldFeedback('tambahPasswordConfirm', null, 'feedbackTambahPasswordConfirm');
        statusTambahUsername = null;
        statusTambahEmail    = null;
        document.getElementById('formTambah').reset();
        new bootstrap.Modal(document.getElementById('modalTambah')).show();
    });

    // Polling username - modal tambah
    document.getElementById('tambahUsername').addEventListener('input', function () {
        clearTimeout(timerTambahUsername);
        const val = this.value.trim();
        if (val === '') {
            clearFieldFeedback('tambahUsername', 'ikonTambahUsername', 'feedbackTambahUsername');
            statusTambahUsername = null;
            return;
        }
        timerTambahUsername = setTimeout(() => {
            pollingCheck(
                urlCheckUsername,
                { username: val },
                'tambahUsername', 'ikonTambahUsername', 'feedbackTambahUsername',
                (available) => { statusTambahUsername = available; }
            );
        }, 500);
    });

    // Polling email - modal tambah
    document.getElementById('tambahEmail').addEventListener('input', function () {
        clearTimeout(timerTambahEmail);
        const val = this.value.trim();
        if (val === '') {
            clearFieldFeedback('tambahEmail', 'ikonTambahEmail', 'feedbackTambahEmail');
            statusTambahEmail = null;
            return;
        }
        timerTambahEmail = setTimeout(() => {
            pollingCheck(
                urlCheckEmail,
                { email: val },
                'tambahEmail', 'ikonTambahEmail', 'feedbackTambahEmail',
                (available) => { statusTambahEmail = available; }
            );
        }, 500);
    });

    // Real-time konfirmasi password - modal tambah
    ['tambahPassword', 'tambahPasswordConfirm'].forEach(id => {
        document.getElementById(id)?.addEventListener('input', function () {
            cekKonfirmasiPassword('tambahPassword', 'tambahPasswordConfirm', 'feedbackTambahPasswordConfirm');
        });
    });

    // Submit Tambah
    document.getElementById('formTambah').addEventListener('submit', function (e) {
        e.preventDefault();
        clearErrors('formTambah');

        // Blokir jika hasil polling konflik
        if (statusTambahUsername === false) {
            document.getElementById('tambahUsername').classList.add('is-invalid');
            document.getElementById('errTambahUsername').textContent = 'Username sudah digunakan.';
            return;
        }
        if (statusTambahEmail === false) {
            document.getElementById('tambahEmail').classList.add('is-invalid');
            document.getElementById('errTambahEmail').textContent = 'Email sudah digunakan.';
            return;
        }

        const spinner   = document.getElementById('spinnerTambah');
        const btnSimpan = document.getElementById('btnSimpanTambah');
        spinner.classList.remove('d-none');
        btnSimpan.disabled = true;

        const formData = new FormData(this);

        fetch(urlStore, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            },
            body: formData,
        })
        .then(res => res.json())
        .then(data => {
            spinner.classList.add('d-none');
            btnSimpan.disabled = false;

            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('modalTambah')).hide();
                Swal.fire({ icon: 'success', title: 'Berhasil', text: data.message, confirmButtonColor: '#0d6efd' });
                muatTabel();
            } else if (data.errors) {
                setErrors(data.errors, 'tambah');
            }
        })
        .catch(() => {
            spinner.classList.add('d-none');
            btnSimpan.disabled = false;
            Swal.fire({ icon: 'error', title: 'Kesalahan', text: 'Terjadi kesalahan. Coba lagi.' });
        });
    });

    // =========================================================
    // MODAL EDIT
    // =========================================================

    function bukaModalEdit(userId) {
        clearErrors('formEdit');
        clearFieldFeedback('editUsername', 'ikonEditUsername', 'feedbackEditUsername');
        clearFieldFeedback('editEmail',    'ikonEditEmail',    'feedbackEditEmail');
        clearFieldFeedback('editPasswordConfirm', null, 'feedbackEditPasswordConfirm');
        statusEditUsername = null;
        statusEditEmail    = null;
        document.getElementById('formEdit').reset();

        fetch(urlShow(userId), {
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
        })
        .then(res => res.json())
        .then(data => {
            if (!data.success) {
                Swal.fire({ icon: 'error', title: 'Kesalahan', text: data.message });
                return;
            }
            const d = data.data;
            document.getElementById('editUserId').value          = d.id;
            document.getElementById('editNama').value            = d.name;
            document.getElementById('editUsername').value        = d.username;
            document.getElementById('editEmail').value           = d.email;
            document.getElementById('editStatus').value          = d.status;
            document.getElementById('previewNama').textContent   = d.name;
            document.getElementById('previewEmail').textContent  = d.email;

            new bootstrap.Modal(document.getElementById('modalEdit')).show();
        })
        .catch(() => {
            Swal.fire({ icon: 'error', title: 'Kesalahan', text: 'Gagal memuat data staff.' });
        });
    }

    // Polling username - modal edit
    document.getElementById('editUsername').addEventListener('input', function () {
        clearTimeout(timerEditUsername);
        const val       = this.value.trim();
        const excludeId = document.getElementById('editUserId').value;
        if (val === '') {
            clearFieldFeedback('editUsername', 'ikonEditUsername', 'feedbackEditUsername');
            statusEditUsername = null;
            return;
        }
        timerEditUsername = setTimeout(() => {
            pollingCheck(
                urlCheckUsername,
                { username: val, exclude_id: excludeId },
                'editUsername', 'ikonEditUsername', 'feedbackEditUsername',
                (available) => { statusEditUsername = available; }
            );
        }, 500);
    });

    // Polling email - modal edit
    document.getElementById('editEmail').addEventListener('input', function () {
        clearTimeout(timerEditEmail);
        const val       = this.value.trim();
        const excludeId = document.getElementById('editUserId').value;
        if (val === '') {
            clearFieldFeedback('editEmail', 'ikonEditEmail', 'feedbackEditEmail');
            statusEditEmail = null;
            return;
        }
        timerEditEmail = setTimeout(() => {
            pollingCheck(
                urlCheckEmail,
                { email: val, exclude_id: excludeId },
                'editEmail', 'ikonEditEmail', 'feedbackEditEmail',
                (available) => { statusEditEmail = available; }
            );
        }, 500);
    });

    // Real-time konfirmasi password - modal edit
    ['editPassword', 'editPasswordConfirm'].forEach(id => {
        document.getElementById(id)?.addEventListener('input', function () {
            // Hanya cek jika field password diisi
            if (document.getElementById('editPassword').value !== '') {
                cekKonfirmasiPassword('editPassword', 'editPasswordConfirm', 'feedbackEditPasswordConfirm');
            } else {
                clearFieldFeedback('editPasswordConfirm', null, 'feedbackEditPasswordConfirm');
            }
        });
    });

    // Submit Edit
    document.getElementById('formEdit').addEventListener('submit', function (e) {
        e.preventDefault();
        clearErrors('formEdit');

        if (statusEditUsername === false) {
            document.getElementById('editUsername').classList.add('is-invalid');
            document.getElementById('errEditUsername').textContent = 'Username sudah digunakan.';
            return;
        }
        if (statusEditEmail === false) {
            document.getElementById('editEmail').classList.add('is-invalid');
            document.getElementById('errEditEmail').textContent = 'Email sudah digunakan.';
            return;
        }

        const userId    = document.getElementById('editUserId').value;
        const spinner   = document.getElementById('spinnerEdit');
        const btnSimpan = document.getElementById('btnSimpanEdit');
        spinner.classList.remove('d-none');
        btnSimpan.disabled = true;

        const formData = new FormData(this);
        formData.append('_method', 'PUT');

        fetch(urlUpdate(userId), {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            },
            body: formData,
        })
        .then(res => res.json())
        .then(data => {
            spinner.classList.add('d-none');
            btnSimpan.disabled = false;

            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('modalEdit')).hide();
                Swal.fire({ icon: 'success', title: 'Berhasil', text: data.message, confirmButtonColor: '#0d6efd' });
                muatTabel();
            } else if (data.errors) {
                setErrors(data.errors, 'edit');
            }
        })
        .catch(() => {
            spinner.classList.add('d-none');
            btnSimpan.disabled = false;
            Swal.fire({ icon: 'error', title: 'Kesalahan', text: 'Terjadi kesalahan. Coba lagi.' });
        });
    });

    // =========================================================
    // HAPUS
    // =========================================================

    function konfirmasiHapus(userId, namaSta) {
        Swal.fire({
            icon: 'warning',
            title: 'Hapus Akun Staff',
            text: `Akun "${namaSta}" akan dihapus. Tindakan ini dapat dipulihkan.`,
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
        }).then(result => {
            if (!result.isConfirmed) return;

            fetch(urlDestroy(userId), {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: '_method=DELETE',
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({ icon: 'success', title: 'Berhasil', text: data.message, confirmButtonColor: '#0d6efd' });
                    muatTabel();
                } else {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: data.message });
                }
            })
            .catch(() => {
                Swal.fire({ icon: 'error', title: 'Kesalahan', text: 'Terjadi kesalahan. Coba lagi.' });
            });
        });
    }

    // =========================================================
    // TOGGLE LIHAT PASSWORD
    // =========================================================

    document.querySelectorAll('.toggle-password').forEach(btn => {
        btn.addEventListener('click', function () {
            const input = document.getElementById(this.dataset.target);
            const icon  = this.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        });
    });

    // --- Init ---
    muatTabel();

})();
</script>
@endpush
