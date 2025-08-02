@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <button type="button" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-calendar"></i> {{ date('d M Y') }}
            </button>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card card-stat h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Total Surat</div>
                        <div class="h5 mb-0 font-weight-bold">{{ $totalLetters }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-envelope-fill fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card card-stat success h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Surat Masuk</div>
                        <div class="h5 mb-0 font-weight-bold">{{ $incomingLetters }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-envelope-arrow-down-fill fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card card-stat warning h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Surat Keluar</div>
                        <div class="h5 mb-0 font-weight-bold">{{ $outgoingLetters }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-envelope-arrow-up-fill fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card card-stat danger h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Kategori</div>
                        <div class="h5 mb-0 font-weight-bold">{{ $totalCategories }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-tags-fill fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Chart -->
    <div class="col-lg-8 mb-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-bar-chart-fill me-1"></i>
                Statistik Surat Bulanan {{ date('Y') }}
            </div>
            <div class="card-body">
                <canvas id="monthlyChart" width="100%" height="40"></canvas>
            </div>
        </div>
    </div>

    <!-- Recent Letters -->
    <div class="col-lg-4 mb-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-clock-history me-1"></i>
                Surat Terbaru
            </div>
            <div class="card-body">
                @forelse($recentLetters as $letter)
                <div class="d-flex align-items-center border-bottom py-2">
                    <div class="flex-grow-1">
                        <h6 class="mb-1">{{ Str::limit($letter->subject, 30) }}</h6>
                        <small class="text-muted">{{ $letter->letter_number }}</small>
                        <br>
                        <small class="text-muted">{{ $letter->created_at->diffForHumans() }}</small>
                    </div>
                    <span class="badge {{ $letter->priority_badge }} priority-badge">
                        {{ ucfirst($letter->priority) }}
                    </span>
                </div>
                @empty
                <p class="text-muted text-center">Belum ada surat</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Chart.js
const ctx = document.getElementById('monthlyChart').getContext('2d');
const monthlyChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
        datasets: [{
            label: 'Jumlah Surat',
            data: @json($chartData),
            borderColor: 'rgb(75, 192, 192)',
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            tension: 0.1
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>
@endpush
@endsection