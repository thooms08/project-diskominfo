<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Lampiran Koran</title>
    <style>
        {!! file_get_contents(resource_path('css/dashboard/document/generate/pdf-koran.css')) !!}
    </style>
</head>

<body>
    <!-- Judul -->
    <div class="tbl-title">TABEL PEMBERITAAN REKOMENDASI KOMUNIKASI</div>
    <div class="tbl-title">PADA MEDIA CETAK LOKAL KARAWANG</div>
    <div class="tbl-subtitle">
        {{ mb_strtoupper($newspaper->created_at->translatedFormat('l, d F Y')) }}
    </div>
    <!-- Tabel -->
    <table class="tbl-koran">
        <tbody>
