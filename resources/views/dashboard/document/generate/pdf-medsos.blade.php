<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Lampiran Media Sosial</title>
    <style>
        {!! file_get_contents(resource_path('css/dashboard/document/generate/pdf-medsos.css')) !!}
    </style>
</head>

<body>
    <!-- Judul -->
    <div class="tbl-title">TABEL ASPIRASI MASYARAKAT DAN TRENDING TOPIK PADA MEDIA SOSIAL</div>
    <div class="tbl-subtitle">
        {{ mb_strtoupper($socmed->created_at->translatedFormat('l, d F Y')) }}
    </div>
    <!-- Tabel -->
    <table class="tbl-medsos">
        <tbody>
