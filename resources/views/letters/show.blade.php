@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Detail Surat</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="{{ route('letters.edit', $letter) }}" class="btn btn-sm btn-warning">
                <i class="bi bi-pencil"></i> Edit
            </a>
            @if($letter->file_path)
            <a href="{{ route('letters.download', $letter) }}" class="btn btn-sm btn-primary">
                <i class="bi bi-download"></i> Download File
            </a>
            @endif
        </div>
        <a href="{{ route('letters.index') }}" class="btn btn-sm btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">{{ $letter->subject }}</h5>
                <div>
                    <span class="badge {{ $letter->type == 'incoming' ? 'bg-info' : 'bg-warning' }} me-2">
                        {{ $letter->type == 'incoming' ? 'Surat Masuk' : 'Surat Keluar' }}
                    </span>
                    <span class="badge {{ $letter->priority_badge }} me-2">
                        {{ ucfirst($letter->priority) }}
                    </span>
                    <span class="badge {{ $letter->status_badge }}">
                        {{ ucfirst($letter->status) }}
                    </span>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-bold">Nomor Surat:</td>
                                <td>{{ $letter->letter_number }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Tanggal Surat:</td>
                                <td>{{ $letter->letter_date->format('d F Y') }}</td>
                            </tr>
                            @if($letter->received_date)
                            <tr>
                                <td class="fw-bold">Tanggal Diterima:</td>
                                <td>{{ $letter->received_date->format('d F Y') }}</td>
                            </tr>
                            @endif
                            @if($letter->sender)
                            <tr>
                                <td class="fw-bold">Pengirim:</td>
                                <td>{{ $letter->sender }}</td>
                            </tr>
                            @endif
                            @if($letter->recipient)
                            <tr>
                                <td class="fw-bold">Penerima:</td>
                                <td>{{ $letter->recipient }}</td>
                            </tr>
                            @endif
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            @if($letter->category)
                            <tr>
                                <td class="fw-bold">Kategori:</td>
                                <td>
                                    <span class="badge" style="background-color: {{ $letter->category->color }}">
                                        {{ $letter->category->name }}
                                    </span>
                                </td>
                            </tr>
                            @endif
                            <tr>
                                <td class="fw-bold">Prioritas:</td>
                                <td>
                                    <span class="badge {{ $letter->priority_badge }}">
                                        {{ ucfirst($letter->priority) }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Status:</td>
                                <td>
                                    <span class="badge {{ $letter->status_badge }}">
                                        {{ ucfirst($letter->status) }}
                                    </span>
                                </td>
                            </tr>
                            @if($letter->file_path)
                            <tr>
                                <td class="fw-bold">File:</td>
                                <td>
                                    <a href="{{ route('letters.download', $letter) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-download"></i> {{ $letter->file_name }}
                                    </a>
                                    <br>
                                    <small class="text-muted">({{ number_format($letter->file_size / 1024, 2) }} KB)</small>
                                </td>
                            </tr>
                            @endif
                        </table>
                    </div>
                </div>

                @if($letter->content)
                <div class="mb-4">
                    <h6 class="fw-bold">Isi Surat:</h6>
                    <div class="p-3 bg-light rounded">
                        {!! nl2br(e($letter->content)) !!}
                    </div>
                </div>
                @endif

                @if($letter->notes)
                <div class="mb-4">
                    <h6 class="fw-bold">Catatan:</h6>
                    <div class="p-3 bg-light rounded">
                        {!! nl2br(e($letter->notes)) !!}
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-info-circle"></i> Informasi Tambahan
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <td><strong>Dibuat oleh:</strong></td>
                        <td>{{ $letter->creator->name ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Tanggal dibuat:</strong></td>
                        <td>{{ $letter->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    @if($letter->updater)
                    <tr>
                        <td><strong>Terakhir diupdate oleh:</strong></td>
                        <td>{{ $letter->updater->name }}</td>
                    </tr>
                    <tr>
                        <td><strong>Tanggal update:</strong></td>
                        <td>{{ $letter->updated_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>

        @if($letter->file_path && in_array(pathinfo($letter->file_path, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png']))
        <div class="card mt-3">
            <div class="card-header">
                <i class="bi bi-image"></i> Preview File
            </div>
            <div class="card-body text-center">
                <img src="{{ Storage::url($letter->file_path) }}" alt="Preview" class="img-fluid rounded">
            </div>
        </div>
        @endif
    </div>
</div>
@endsection