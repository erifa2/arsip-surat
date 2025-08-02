@extends('layouts.app')

@section('title', 'Statistik Surat')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2>Statistik Surat</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('user.letters.index') }}">Daftar Surat</a></li>
                            <li class="breadcrumb-item active">Statistik</li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <a href="{{ route('user.letters.index') }}" class="btn btn-secondary">
                        <i class="fas fa-list"></i> Kembali ke Daftar
                    </a>
                </div>
            </div>

            <!-- Summary Cards -->
            <div class="row mb-4">
                <div class="col-lg-3 col-md-6">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h3 class="card-title">{{ number_format($stats['total_letters']) }}</h3>
                                    <p class="card-text">Total Surat</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-envelope fa-2x"></i>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-primary border-primary">
                            <a href="{{ route('user.letters.index') }}" class="text-white text-decoration-none">
                                Lihat Semua <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h3 class="card-title">{{ number_format($stats['incoming_letters']) }}</h3>
                                    <p class="card-text">Surat Masuk</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-inbox fa-2x"></i>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-success border-success">
                            <a href="{{ route('user.letters.by-type', 'incoming') }}" class="text-white text-decoration-none">
                                Lihat Detail <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h3 class="card-title">{{ number_format($stats['outgoing_letters']) }}</h3>
                                    <p class="card-text">Surat Keluar</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-paper-plane fa-2x"></i>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-info border-info">
                            <a href="{{ route('user.letters.by-type', 'outgoing') }}" class="text-white text-decoration-none">
                                Lihat Detail <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h3 class="card-title">{{ number_format($stats['recent_letters']) }}</h3>
                                    <p class="card-text">Surat 7 Hari Terakhir</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-clock fa-2x"></i>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-warning border-warning">
                            <a href="{{ route('user.letters.recent') }}" class="text-white text-decoration-none">
                                Lihat Recent <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Priority Statistics -->
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Statistik Berdasarkan Prioritas</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-6 mb-3">
                                    <div class="border-start border-danger border-4 ps-3">
                                        <h4 class="text-danger mb-1">{{ number_format($stats['by_priority']['urgent']) }}</h4>
                                        <p class="text-muted mb-0">Mendesak</p>
                                        <a href="{{ route('user.letters.by-priority', 'urgent') }}" class="btn btn-sm btn-outline-danger mt-1">
                                            Lihat Detail
                                        </a>
                                    </div>
                                </div>
                                <div class="col-6 mb-3">
                                    <div class="border-start border-warning border-4 ps-3">
                                        <h4 class="text-warning mb-1">{{ number_format($stats['by_priority']['high']) }}</h4>
                                        <p class="text-muted mb-0">Tinggi</p>
                                        <a href="{{ route('user.letters.by-priority', 'high') }}" class="btn btn-sm btn-outline-warning mt-1">
                                            Lihat Detail
                                        </a>
                                    </div>
                                </div>
                                <div class="col-6 mb-3">
                                    <div class="border-start border-primary border-4 ps-3">
                                        <h4 class="text-primary mb-1">{{ number_format($stats['by_priority']['normal']) }}</h4>
                                        <p class="text-muted mb-0">Normal</p>
                                        <a href="{{ route('user.letters.by-priority', 'normal') }}" class="btn btn-sm btn-outline-primary mt-1">
                                            Lihat Detail
                                        </a>
                                    </div>
                                </div>
                                <div class="col-6 mb-3">
                                    <div class="border-start border-success border-4 ps-3">
                                        <h4 class="text-success mb-1">{{ number_format($stats['by_priority']['low']) }}</h4>
                                        <p class="text-muted mb-0">Rendah</p>
                                        <a href="{{ route('user.letters.by-priority', 'low') }}" class="btn btn-sm btn-outline-success mt-1">
                                            Lihat Detail
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Status Statistics -->
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Statistik Berdasarkan Status</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span>Terkirim</span>
                                    <strong>{{ number_format($stats['by_status']['sent']) }}</strong>
                                </div>
                                <div class="progress" style="height: 10px;">
                                    @php
                                        $totalStatus = array_sum($stats['by_status']);
                                        $sentPercentage = $totalStatus > 0 ? ($stats['by_status']['sent'] / $totalStatus) * 100 : 0;
                                    @endphp
                                    <div class="progress-bar bg-info" style="width: {{ $sentPercentage }}%"></div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span>Diterima</span>
                                    <strong>{{ number_format($stats['by_status']['received']) }}</strong>
                                </div>
                                <div class="progress" style="height: 10px;">
                                    @php
                                        $receivedPercentage = $totalStatus > 0 ? ($stats['by_status']['received'] / $totalStatus) * 100 : 0;
                                    @endphp
                                    <div class="progress-bar bg-success" style="width: {{ $receivedPercentage }}%"></div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span>Diarsipkan</span>
                                    <strong>{{ number_format($stats['by_status']['archived']) }}</strong>
                                </div>
                                <div class="progress" style="height: 10px;">
                                    @php
                                        $archivedPercentage = $totalStatus > 0 ? ($stats['by_status']['archived'] / $totalStatus) * 100 : 0;
                                    @endphp
                                    <div class="progress-bar bg-dark" style="width: {{ $archivedPercentage }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Aksi Cepat</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <div class="d-grid">
                                        <a href="{{ route('user.letters.index', ['sort_by' => 'letter_date', 'sort_order' => 'desc']) }}" 
                                           class="btn btn-outline-primary">
                                            <i class="fas fa-sort-amount-down"></i>
                                            Surat Terbaru
                                        </a>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <div class="d-grid">
                                        <a href="{{ route('user.letters.by-priority', 'urgent') }}" 
                                           class="btn btn-outline-danger">
                                            <i class="fas fa-exclamation-triangle"></i>
                                            Surat Mendesak
                                        </a>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <div class="d-grid">
                                        <a href="{{ route('user.letters.recent') }}" 
                                           class="btn btn-outline-warning">
                                            <i class="fas fa-clock"></i>
                                            Surat Recent
                                        </a>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <div class="d-grid">
                                        <a href="{{ route('user.letters.index', ['type' => 'incoming']) }}" 
                                           class="btn btn-outline-success">
                                            <i class="fas fa-inbox"></i>
                                            Surat Masuk
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Auto refresh statistics every 5 minutes
    setInterval(function() {
        // You can implement AJAX refresh here if needed
        console.log('Statistics auto-refresh available');
    }, 300000); // 5 minutes
</script>
@endpush
@endsection