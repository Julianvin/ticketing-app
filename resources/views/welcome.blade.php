@extends('layouts.app')

@section('title', 'Welcome')

@push('styles')
<style>
    .hero-section {
        min-height: 70vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 50%, #084298 100%);
        border-radius: 1rem;
        color: #fff;
        position: relative;
        overflow: hidden;
    }

    .hero-section::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 60%);
        animation: pulseGlow 6s ease-in-out infinite;
    }

    @keyframes pulseGlow {
        0%, 100% { transform: translate(0, 0) scale(1); }
        50% { transform: translate(10%, 10%) scale(1.1); }
    }

    .hero-content {
        position: relative;
        z-index: 1;
        text-align: center;
        padding: 3rem 1.5rem;
    }

    .hero-icon {
        font-size: 4.5rem;
        margin-bottom: 1.5rem;
        display: inline-block;
        animation: floatIcon 3s ease-in-out infinite;
    }

    @keyframes floatIcon {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-12px); }
    }

    .hero-title {
        font-size: 2.75rem;
        font-weight: 800;
        margin-bottom: 1rem;
        letter-spacing: -0.5px;
    }

    .hero-subtitle {
        font-size: 1.2rem;
        opacity: 0.9;
        max-width: 560px;
        margin: 0 auto 2.5rem;
        line-height: 1.7;
    }

    .btn-hero {
        padding: 0.85rem 2.5rem;
        font-size: 1.1rem;
        font-weight: 600;
        border-radius: 50px;
        background: #fff;
        color: #0d6efd;
        border: none;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0,0,0,0.15);
    }

    .btn-hero:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.25);
        background: #f0f6ff;
        color: #084298;
    }

    .btn-hero i {
        transition: transform 0.3s ease;
    }

    .btn-hero:hover i {
        transform: translateX(4px);
    }

    /* Feature Cards */
    .feature-card {
        border: none;
        border-radius: 0.75rem;
        transition: all 0.3s ease;
        height: 100%;
    }

    .feature-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 30px rgba(0,0,0,0.1);
    }

    .feature-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 1rem;
    }

    .feature-icon.blue { background: #e7f1ff; color: #0d6efd; }
    .feature-icon.green { background: #d1f7e5; color: #198754; }
    .feature-icon.orange { background: #fff3cd; color: #fd7e14; }
</style>
@endpush

@section('content')

{{-- Hero Section --}}
<section class="hero-section mb-5">
    <div class="hero-content">
        <div class="hero-icon">
            <i class="bi bi-shield-lock-fill"></i>
        </div>
        <h1 class="hero-title">Secure Ticketing System</h1>
        <p class="hero-subtitle">
            Sistem manajemen tiket yang aman dan efisien. 
            Buat, kelola, dan pantau tiket dengan mudah.
        </p>
        <a href="{{ route('tickets.index') }}" class="btn btn-hero">
            Mulai Sekarang <i class="bi bi-arrow-right ms-2"></i>
        </a>
    </div>
</section>

{{-- Feature Cards --}}
<section class="mb-5">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card feature-card p-4">
                <div class="feature-icon blue">
                    <i class="bi bi-ticket-detailed-fill"></i>
                </div>
                <h5 class="fw-bold">Kelola Tiket</h5>
                <p class="text-muted mb-0">
                    Buat dan kelola tiket support dengan antarmuka yang intuitif dan mudah digunakan.
                </p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card feature-card p-4">
                <div class="feature-icon green">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
                <h5 class="fw-bold">Pantau Status</h5>
                <p class="text-muted mb-0">
                    Lacak status tiket secara real-time dari open hingga closed dengan mudah.
                </p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card feature-card p-4">
                <div class="feature-icon orange">
                    <i class="bi bi-lightning-fill"></i>
                </div>
                <h5 class="fw-bold">Prioritas Cepat</h5>
                <p class="text-muted mb-0">
                    Atur prioritas tiket agar masalah penting dapat ditangani lebih cepat.
                </p>
            </div>
        </div>
    </div>
</section>

@endsection
