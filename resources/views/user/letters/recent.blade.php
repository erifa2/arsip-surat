@extends('layouts.app')

@section('title', 'Surat Terbaru')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2>Surat Terbaru</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('user.letters.index') }}">Daftar Surat</a></li>
                            <li class="breadcrumb-item active">Surat Terbaru</li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <a href="{{ route('user.letters.index') }}" class="btn btn-secondary">
                        <i class="fas fa-list"></i> Semua Surat
                    </a>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">
                            <i class="fas fa-clock text-warning me-2"></i>
                            Surat Terbaru ({{ $letters->count() }} surat)
                        </h4>
                        
                        <!-- Time Filter Buttons -->
                        <div class="btn-group" role="group">
                            <a href="{{ route('user.letters.recent', ['limit' => 5]) }}" 
                               class="btn btn-sm btn-outline-primary {{ request('limit') == 5 ? 'active' : '' }}">
                                5 Terakhir
                            </a>
                            <a href="{{ route('user.letters.recent', ['limit' => 10]) }}" 
                               class="btn btn-sm btn-outline-primary {{ request('limit') == 10 || !request('limit') ? 'active' : '' }}">
                                10 Terakhir
                            </a>
                            <a href="{{ route('user.letters.recent', ['limit' => 20]) }}" 
                               class="btn btn-sm btn-outline-primary {{ request('limit') == 20 ? 'active' : '' }}">
                                20 Terakhir
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    @if($letters->count() > 0)
                        <!-- Letters List -->
                        <div class="row">
                            @foreach($letters as $letter)
                                <div class="col-lg-6 mb-3">
                                    <div class="card border-start border-4 {{ $letter->type === 'incoming' ? 'border-success' : 'border-info' }} h-100">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <h6 class="card-title mb-0">
                                                    <a href="{{ route('user.letters.show', $letter) }}" 
                                                       class="text-decoration-none">
                                                        {{ $letter->letter_number }}
                                                    </a>
                                                </h6>
                                                <div class="d-flex gap-1">
                                                    <span class="badge {{ $letter->type === 'incoming' ? 'bg-success' : 'bg-info' }}">
                                                        {{ $letter->type === 'incoming' ? 'Masuk' : 'Keluar' }}
                                                    </span>
                                                    <span class="badge {{ $letter->priority_badge }}">
                                                        @switch($letter->priority)
                                                            @case('low') Rendah @break
                                                            @case('normal') Normal @break
                                                            @case('high') Tinggi @break
                                                            @case('urgent') Mendesak @break
                                                            @default {{ ucfirst($letter->priority) }}
                                                        @endswitch
                                                    </span>
                                                </div>
                                            </div>
                                            
                                            <p class="card-text">
                                                <strong>Subjek:</strong> {{ Str::limit($letter->subject, 60) }}
                                            </p>
                                            
                                            <div class="row">
                                                <div class="col-6">
                                                    <small class="text-muted">
                                                        <strong>{{ $letter->type === 'incoming' ? 'Dari' : 'Kepada' }}:</strong><br>
                                                        {{ Str::limit($letter->type === 'incoming' ? $letter->sender : $letter->recipient, 30) }}
                                                    </small>
                                                </div>
                                                <div class="col-6">
                                                    @if($letter->category)
                                                        <small class="text-muted">
                                                            <strong>Kategori:</strong><br>
                                                            <span class="badge bg-secondary">{{ $letter->category->name }}</span>
                                                        </small>
                                                    @endif
                                                </div>
                                            </div>
                                            
                                            <hr class="my-2">
                                            
                                            <div class="d-flex justify-content-between align-items-center">
                                                <small class="text-muted">
                                                    <i class="fas fa-calendar"></i>
                                                    {{ $letter->letter_date ? $letter->letter_date->format('d M Y') : '-' }}
                                                    <br>
                                                    <i class="fas fa-clock"></i>
                                                    Dibuat {{ $letter->created_at->diffForHumans() }}
                                                </small>
                                                
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ route('user.letters.show', $letter) }}" 
                                                       class="btn btn-outline-primary" title="Lihat Detail">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    @if($letter->file_path)
                                                        <a href="{{ route('user.letters.download', $letter) }}" 
                                                           class="btn btn-outline-success" title="Download File">
                                                            <i class="fas fa-download"></i>
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Show More Button -->
                        @if($letters->count() >= 10)
                            <div class="text-center mt-3">
                                <a href="{{ route('user.letters.index', ['sort_by' => 'created_at', 'sort_order' => 'desc']) }}" 
                                   class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Lihat Semua Surat
                                </a>
                            </div>
                        @endif
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-clock fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Tidak ada surat terbaru</h5>
                            <p class="text-muted">Belum ada surat yang dibuat</p>
                            <a href="{{ route('user.letters.index') }}" class="btn btn-primary">
                                <i class="fas fa-list"></i> Lihat Semua Surat
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Timeline View (Alternative Layout) -->
            @if($letters->count() > 0)
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-history"></i> Timeline Surat Terbaru
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="timeline">
                            @foreach($letters->take(5) as $index => $letter)
                                <div class="timeline-item">
                                    <div class="timeline-marker {{ $letter->type === 'incoming' ? 'bg-success' : 'bg-info' }}">
                                        <i class="fas {{ $letter->type === 'incoming' ? 'fa-inbox' : 'fa-paper-plane' }}"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6 class="mb-1">
                                                    <a href="{{ route('user.letters.show', $letter) }}" class="text-decoration-none">
                                                        {{ $letter->letter_number }}
                                                    </a>
                                                    <span class="badge {{ $letter->priority_badge }} ms-2">
                                                        {{ ucfirst($letter->priority) }}
                                                    </span>
                                                </h6>
                                                <p class="mb-1">{{ Str::limit($letter->subject, 80) }}</p>
                                                <small class="text-muted">
                                                    {{ $letter->type === 'incoming' ? 'Dari: ' . $letter->sender : 'Kepada: ' . $letter->recipient }}
                                                </small>
                                            </div>
                                            <small class="text-muted">{{ $letter->created_at->diffForHumans() }}</small>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

@push('styles')
<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 15px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #dee2e6;
}

.timeline-item {
    position: relative;
    margin-bottom: 30px;
}

.timeline-marker {
    position: absolute;
    left: -22px;
    top: 0;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 12px;
}

.timeline-content {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
    border: 1px solid #dee2e6;
}
</style>
@endpush
@endsection