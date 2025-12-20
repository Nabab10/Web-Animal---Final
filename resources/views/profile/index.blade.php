@extends('layouts.index')

@section('toolbar')
<div data-kt-swapper="true" data-kt-swapper-mode="prepend"
    data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
    class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">Espace - Profile Utilisateur</h1>
</div>
@endsection
@section('title', 'Mon Profil')

@section('content')
<style>
    body {
        background: #f5f7fb;
    }

    .profile-header {
        background: #fff;
        border-radius: 12px;
        padding: 24px;
        box-shadow: 0 6px 20px rgba(0,0,0,.06);
    }

    .profile-avatar {
        width: 96px;
        height: 96px;
        border-radius: 50%;
        object-fit: cover;
    }

    .verified-badge {
        color: #0d6efd;
        font-size: 18px;
    }

    .stat-box {
        border: 1px dashed #ddd;
        border-radius: 10px;
        padding: 16px;
        text-align: center;
        min-width: 150px;
    }

    .stat-box h4 {
        font-weight: 700;
        margin-bottom: 4px;
    }

    .stat-up {
        color: #16a34a;
    }

    .stat-down {
        color: #dc2626;
    }

    .nav-profile {
        border-bottom: 1px solid #eee;
        margin-top: 30px;
    }

    .nav-profile .nav-link {
        color: #6b7280;
        padding: 14px 18px;
        font-weight: 500;
    }

    .nav-profile .nav-link.active {
        color: #2563eb;
        border-bottom: 2px solid #2563eb;
        background: transparent;
    }

    .profile-card {
        background: #fff;
        border-radius: 12px;
        padding: 24px;
        margin-top: 24px;
        box-shadow: 0 6px 20px rgba(0,0,0,.06);
    }

    .profile-label {
        color: #6b7280;
        font-weight: 500;
    }

    .btn-primary {
        border-radius: 10px;
        padding: 8px 18px;
    }

    .btn-outline-secondary {
        border-radius: 10px;
        padding: 8px 18px;
    }
</style>

<div class="container py-5">

    {{-- HEADER --}}
    <div class="profile-header">
        <div class="row align-items-center">
            <div class="col-md-6 d-flex align-items-center gap-3">
                <img src="{{ asset('assets/3135715.png') }}" class="profile-avatar">

                <div>
                    <h4 class="mb-1">
                        {{ $user->nom }} {{ $user->prenom }}
                        <i class="bi bi-patch-check-fill verified-badge"></i>
                    </h4>
                    <div class="text-muted small">
                        <i class="bi bi-person"></i> {{ ucfirst($user->getRoleNames()->first()) }}
                        &nbsp;&nbsp;
                        <i class="bi bi-geo-alt"></i> Bénin
                        &nbsp;&nbsp;
                        <i class="bi bi-envelope"></i> {{ $user->email }}
                    </div>
                </div>
            </div>

            <div class="col-md-6 text-end">
                <button class="btn btn-outline-secondary me-2">Follow</button>
                <button class="btn btn-primary">Hire Me</button>
            </div>
        </div>

        {{-- STATS --}}
        <div class="d-flex justify-content-between align-items-center mt-4 flex-wrap gap-3">
            <div class="d-flex gap-3">
                <div class="stat-box">
                    <h4 class="stat-up">↑ $4,500</h4>
                    <div class="text-muted small">Earnings</div>
                </div>
                <div class="stat-box">
                    <h4 class="stat-down">↓ 80</h4>
                    <div class="text-muted small">Projects</div>
                </div>
                <div class="stat-box">
                    <h4 class="stat-up">↑ 60%</h4>
                    <div class="text-muted small">Success Rate</div>
                </div>
            </div>

            <div style="min-width:260px">
                <div class="d-flex justify-content-between small mb-1">
                    <span class="text-muted">Profile Completion</span>
                    <strong>100%</strong>
                </div>
                <div class="progress" style="height:6px">
                    <div class="progress-bar bg-success" style="width:100%"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- NAV --}}
    <ul class="nav nav-profile mt-4">
        <li class="nav-item"><a class=" active">Gestion des bovins </a></li>
        
    </ul>

    {{-- PROFILE DETAILS --}}
    <div class="profile-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="mb-0">Profile Details</h5>
            <a href="#" class="btn btn-danger">Actif</a>
        </div>

        <div class="row mb-3">
            <div class="col-md-3 profile-label">Nom et Prénoms</div>
            <div class="col-md-9 fw-semibold">{{ $user->nom }} {{ $user->prenom }}</div>
        </div>

        <div class="row mb-3">
            <div class="col-md-3 profile-label">Role</div>
            <div class="col-md-9 fw-semibold">{{ $user->getRoleNames()->first() ?? '-' }}</div>
        </div>

        <div class="row mb-3">
            <div class="col-md-3 profile-label">E-mail</div>
            <div class="col-md-9 fw-semibold">{{ $user->email }}</div>
        </div>


        <div class="row mb-3">
            <div class="col-md-3 profile-label">Telephone</div>
            <div class="col-md-9 fw-semibold">{{ $user->telephone }}</div>
        </div>

        
    </div>

</div>
@endsection
