@extends('dashboard.layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6 col-xl-5">
        @if(session('success'))
        <div class="alert-m3 success mb-4">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
        </div>
        @endif
        <div id="alertBox" style="display:none;"></div>
        <div class="profile-card">
