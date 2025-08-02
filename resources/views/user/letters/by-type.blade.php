@extends('layouts.app')

@section('title', 'Surat ' . ($type === 'incoming' ? 'Masuk' : 'Keluar'))

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2>Surat {{ $type === 'incoming' ? 'Masuk' : 'Keluar' }}</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('user.letters.index') }}">Daftar Surat</a></li>
                            <li class="breadcrumb-item active">{{ $type === 'incoming' ? 'Surat Masuk' : 'Surat Keluar' }}</li>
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
                            <span class="badge {{ $type === 'incoming' ? 'bg-success' : 'bg-info' }} me-2">
                                {{ $letters->total() }}
                            </span>
                            Surat {{ $type === 'incoming' ? 'Masuk' : 'Keluar' }}
                        </h4>
                        
                        <!-- Quick Links -->
                        <div class="btn-group" role="group">
                            <a href="{{ route('user.letters.by-type', 'incoming') }}" 
                               class="btn btn-sm {{ $type === 'incoming' ? 'btn-success' : 'btn-outline-success' }}">
                                Surat Masuk
                            </a>
                            <a href="{{ route('user.letters.by-type', 'outgoing') }}" 
                               class="btn btn-sm {{ $type === 'outgoing' ? 'btn-info' : 'btn-outline-info' }}">
                                Surat Keluar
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
                                        <th>Subjek</th>
                                        <th>{{ $type === 'incoming' ? 'Pengirim' : 'Penerima' }}</th>
                                        <th>Kategori</th>
                                        <th>Tanggal</th>
                                        <th>Prioritas</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($letters as $letter)
                                        <tr>
                                            <td>
                                                <a href="{{ route('user.letters.show', $letter) }}" 
                                                   class="text-decoration-none fw-bold">
                                                    {{ $letter->letter_number }}
                                                </a>
                                            </td>
                                            <td>
                                                <div class="text-truncate" style="max-width: 250px;" title="{{ $letter->subject }}">
                                                    {{ $letter->subject }}
                                                </div>
                                            </td>
                                            <td>
                                                {{ $type === 'incoming' ? $letter->sender : $letter->recipient }}
                                            </td>
                                            <td>
                                                @if($letter->category)
                                                    <span class="badge bg-secondary">{{ $letter->category->name }}</span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>{{ $letter->letter_date ? $letter->letter_date->format('d/m/Y') : '-' }}</td>
                                            <td>
                                                <span class="badge {{ $letter->priority_badge }}">
                                                    @switch($letter->priority)
                                                        @case('low') Rendah @break
                                                        @case('normal') Normal @break
                                                        @case('high') Tinggi @break
                                                        @case('urgent') Mendesak @break
                                                        @default {{ ucfirst($letter->priority) }}
                                                    @endswitch
                                                </span>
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
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Tidak ada surat {{ $type === 'incoming' ? 'masuk' : 'keluar' }} ditemukan</h5>
                            <p class="text-muted">Belum ada data surat untuk kategori ini</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection