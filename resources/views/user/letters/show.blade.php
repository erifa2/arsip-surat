@extends('layouts.app')

@section('title', 'Detail Surat - ' . $letter->letter_number)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2>Detail Surat</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('user.letters.index') }}">Daftar Surat</a></li>
                            <li class="breadcrumb-item active">{{ $letter->letter_number }}</li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <a href="{{ route('user.letters.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    @if($letter->file_path)
                        <a href="{{ route('user.letters.download', $letter) }}" class="btn btn-success">
                            <i class="fas fa-download"></i> Download File
                        </a>
                    @endif
                </div>
            </div>

            <div class="row">
                <!-- Main Content -->
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">Informasi Surat</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Nomor Surat</label>
                                        <p class="form-control-plaintext">{{ $letter->letter_number }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Jenis Surat</label>
                                        <p class="form-control-plaintext">
                                            <span class="badge {{ $letter->type === 'incoming' ? 'bg-success' : 'bg-info' }} fs-6">
                                                {{ $letter->type === 'incoming' ? 'Surat Masuk' : 'Surat Keluar' }}
                                            </span>
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Subjek</label>
                                <p class="form-control-plaintext">{{ $letter->subject }}</p>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">{{ $letter->type === 'incoming' ? 'Pengirim' : 'Penerima' }}</label>
                                        <p class="form-control-plaintext">
                                            {{ $letter->type === 'incoming' ? $letter->sender : $letter->recipient }}
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Kategori</label>
                                        <p class="form-control-plaintext">
                                            @if($letter->category)
                                                <span class="badge bg-secondary fs-6">{{ $letter->category->name }}</span>
                                            @else
                                                <span class="text-muted">Tidak ada kategori</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Tanggal Surat</label>
                                        <p class="form-control-plaintext">
                                            {{ $letter->letter_date ? $letter->letter_date->format('d F Y') : '-' }}
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Tanggal Diterima</label>
                                        <p class="form-control-plaintext">
                                            {{ $letter->received_date ? $letter->received_date->format('d F Y') : '-' }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Prioritas</label>
                                        <p class="form-control-plaintext">
                                            <span class="badge {{ $letter->priority_badge }} fs-6">
                                                @switch($letter->priority)
                                                    @case('low') Rendah @break
                                                    @case('normal') Normal @break
                                                    @case('high') Tinggi @break
                                                    @case('urgent') Mendesak @break
                                                    @default {{ ucfirst($letter->priority) }}
                                                @endswitch
                                            </span>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Status</label>
                                        <p class="form-control-plaintext">
                                            <span class="badge {{ $letter->status_badge }} fs-6">
                                                @switch($letter->status)
                                                    @case('sent') Terkirim @break
                                                    @case('received') Diterima @break
                                                    @case('archived') Diarsipkan @break
                                                    @default {{ ucfirst($letter->status) }}
                                                @endswitch
                                            </span>
                                        </p>
                                    </div>
                                </div>
                            </div>

                            @if($letter->content)
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Isi Surat</label>
                                    <div class="border rounded p-3 bg-light">
                                        {!! nl2br(e($letter->content)) !!}
                                    </div>
                                </div>
                            @endif

                            @if($letter->notes)
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Catatan</label>
                                    <div class="border rounded p-3 bg-light">
                                        {!! nl2br(e($letter->notes)) !!}
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <!-- File Information -->
                    @if($letter->file_path)
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="card-title mb-0">File Lampiran</h5>
                            </div>
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <i class="fas fa-file-pdf fa-2x text-danger me-3"></i>
                                    <div>
                                        <h6 class="mb-1">{{ $letter->file_name }}</h6>
                                        <small class="text-muted">
                                            {{ $letter->file_size ? number_format($letter->file_size / 1024, 2) . ' KB' : 'Unknown size' }}
                                        </small>
                                    </div>
                                </div>
                                <a href="{{ route('user.letters.download', $letter) }}" class="btn btn-success btn-sm w-100">
                                    <i class="fas fa-download"></i> Download File
                                </a>
                            </div>
                        </div>
                    @endif

                    <!-- Metadata -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Informasi Tambahan</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <small class="text-muted">Dibuat oleh:</small>
                                <div>{{ $letter->creator->name ?? 'Unknown' }}</div>
                            </div>
                            
                            <div class="mb-3">
                                <small class="text-muted">Tanggal dibuat:</small>
                                <div>{{ $letter->created_at->format('d F Y, H:i') }}</div>
                            </div>
                            
                            @if($letter->updated_at != $letter->created_at)
                                <div class="mb-3">
                                    <small class="text-muted">Terakhir diupdate:</small>
                                    <div>{{ $letter->updated_at->format('d F Y, H:i') }}</div>
                                    @if($letter->updater)
                                        <small class="text-muted">oleh {{ $letter->updater->name }}</small>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Related Letters -->
                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Surat Terkait</h5>
                        </div>
                        <div class="card-body">
                            @php
                                $relatedLetters = \App\Models\Letter::where('id', '!=', $letter->id)
                                    ->where('status', '!=', 'draft')
                                    ->where(function($query) use ($letter) {
                                        $query->where('category_id', $letter->category_id)
                                              ->orWhere('sender', $letter->sender)
                                              ->orWhere('recipient', $letter->recipient);
                                    })
                                    ->orderBy('letter_date', 'desc')
                                    ->limit(5)
                                    ->get();
                            @endphp
                            
                            @if($relatedLetters->count() > 0)
                                @foreach($relatedLetters as $relatedLetter)
                                    <div class="border-bottom pb-2 mb-2">
                                        <a href="{{ route('user.letters.show', $relatedLetter) }}" 
                                           class="text-decoration-none">
                                            <div class="fw-bold">{{ $relatedLetter->letter_number }}</div>
                                            <small class="text-muted">{{ Str::limit($relatedLetter->subject, 50) }}</small>
                                            <br>
                                            <small class="text-muted">
                                                {{ $relatedLetter->letter_date ? $relatedLetter->letter_date->format('d/m/Y') : '-' }}
                                            </small>
                                        </a>
                                    </div>
                                @endforeach
                            @else
                                <p class="text-muted">Tidak ada surat terkait</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection