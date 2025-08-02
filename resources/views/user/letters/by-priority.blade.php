@extends('layouts.app')

@section('title', 'Surat Prioritas ' . ucfirst($priority))

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2>Surat Prioritas 
                        @switch($priority)
                            @case('low') Rendah @break
                            @case('normal') Normal @break
                            @case('high') Tinggi @break
                            @case('urgent') Mendesak @break
                            @default {{ ucfirst($priority) }}
                        @endswitch
                    </h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('user.letters.index') }}">Daftar Surat</a></li>
                            <li class="breadcrumb-item active">Prioritas {{ ucfirst($priority) }}</li>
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
                            @php
                                $priorityBadges = [
                                    'low' => 'bg-success',
                                    'normal' => 'bg-primary',
                                    'high' => 'bg-warning',
                                    'urgent' => 'bg-danger'
                                ];
                            @endphp
                            <span class="badge {{ $priorityBadges[$priority] ?? 'bg-secondary' }} me-2">
                                {{ $letters->total() }}
                            </span>
                            Surat Prioritas 
                            @switch($priority)
                                @case('low') Rendah @break
                                @case('normal') Normal @break
                                @case('high') Tinggi @break
                                @case('urgent') Mendesak @break
                                @default {{ ucfirst($priority) }}
                            @endswitch
                        </h4>
                        
                        <!-- Priority Filter Buttons -->
                        <div class="btn-group" role="group">
                            <a href="{{ route('user.letters.by-priority', 'urgent') }}" 
                               class="btn btn-sm {{ $priority === 'urgent' ? 'btn-danger' : 'btn-outline-danger' }}">
                                Mendesak
                            </a>
                            <a href="{{ route('user.letters.by-priority', 'high') }}" 
                               class="btn btn-sm {{ $priority === 'high' ? 'btn-warning' : 'btn-outline-warning' }}">
                                Tinggi
                            </a>
                            <a href="{{ route('user.letters.by-priority', 'normal') }}" 
                               class="btn btn-sm {{ $priority === 'normal' ? 'btn-primary' : 'btn-outline-primary' }}">
                                Normal
                            </a>
                            <a href="{{ route('user.letters.by-priority', 'low') }}" 
                               class="btn btn-sm {{ $priority === 'low' ? 'btn-success' : 'btn-outline-success' }}">
                                Rendah
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    @if($letters->count() > 0)
                        <!-- Results Info -->
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <small class="text-muted">
                                Menampilkan {{ $letters->firstItem() ?? 0 }} - {{ $letters->lastItem() ?? 0 }} 
                                dari {{ $letters->total() }} surat
                            </small>
                        </div>

                        <!-- Letters Table -->
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Nomor Surat</th>
                                        <th>Jenis</th>
                                        <th>Subjek</th>
                                        <th>Pengirim/Penerima</th>
                                        <th>Kategori</th>
                                        <th>Tanggal</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($letters as $letter)
                                        <tr class="{{ $priority === 'urgent' ? 'table-danger' : ($priority === 'high' ? 'table-warning' : '') }}">
                                            <td>
                                                <a href="{{ route('user.letters.show', $letter) }}" 
                                                   class="text-decoration-none fw-bold">
                                                    {{ $letter->letter_number }}
                                                </a>
                                            </td>
                                            <td>
                                                <span class="badge {{ $letter->type === 'incoming' ? 'bg-success' : 'bg-info' }}">
                                                    {{ $letter->type === 'incoming' ? 'Masuk' : 'Keluar' }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="text-truncate" style="max-width: 200px;" title="{{ $letter->subject }}">
                                                    {{ $letter->subject }}
                                                    @if($priority === 'urgent')
                                                        <i class="fas fa-exclamation-triangle text-danger ms-1" title="Prioritas Mendesak"></i>
                                                    @elseif($priority === 'high')
                                                        <i class="fas fa-exclamation-circle text-warning ms-1" title="Prioritas Tinggi"></i>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>
                                                @if($letter->type === 'incoming')
                                                    <strong>Dari:</strong> {{ $letter->sender }}
                                                @else
                                                    <strong>Kepada:</strong> {{ $letter->recipient }}
                                                @endif
                                            </td>
                                            <td>
                                                @if($letter->category)
                                                    <span class="badge bg-secondary">{{ $letter->category->name }}</span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                {{ $letter->letter_date ? $letter->letter_date->format('d/m/Y') : '-' }}
                                                @if($letter->letter_date && $letter->letter_date->diffInDays(now()) <= 7)
                                                    <small class="badge bg-info">Baru</small>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge {{ $letter->status_badge }}">
                                                    @switch($letter->status)
                                                        @case('sent') Terkirim @break
                                                        @case('received') Diterima @break
                                                        @case('archived') Diarsipkan @break
                                                        @default {{ ucfirst($letter->status) }}
                                                    @endswitch
                                                </span>
                                            </td>
                                            <td>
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
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center">
                            {{ $letters->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-exclamation-triangle fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Tidak ada surat dengan prioritas 
                                @switch($priority)
                                    @case('low') rendah @break
                                    @case('normal') normal @break
                                    @case('high') tinggi @break
                                    @case('urgent') mendesak @break
                                    @default {{ $priority }}
                                @endswitch
                            </h5>
                            <p class="text-muted">Belum ada data surat untuk kategori prioritas ini</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection