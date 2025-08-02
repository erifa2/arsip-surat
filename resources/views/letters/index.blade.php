@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Kelola Surat</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="{{ route('letters.create') }}" class="btn btn-sm btn-primary">
                <i class="bi bi-plus"></i> Tambah Surat
            </a>
        </div>
    </div>
</div>

<!-- Filter Form -->
<div class="card mb-4" x-data="{ showFilters: false }">
    <div class="card-header">
        <button class="btn btn-link p-0" @click="showFilters = !showFilters">
            <i class="bi bi-funnel"></i> Filter & Pencarian
            <i class="bi bi-chevron-down" x-show="!showFilters"></i>
            <i class="bi bi-chevron-up" x-show="showFilters"></i>
        </button>
    </div>
    <div class="card-body" x-show="showFilters" x-collapse>
        <form method="GET" action="{{ route('letters.index') }}">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label for="search" class="form-label">Pencarian</label>
                    <input type="text" class="form-control" id="search" name="search" 
                           value="{{ request('search') }}" placeholder="Cari nomor, subjek, pengirim...">
                </div>
                <div class="col-md-2 mb-3">
                    <label for="type" class="form-label">Jenis</label>
                    <select class="form-select" id="type" name="type">
                        <option value="">Semua</option>
                        <option value="incoming" {{ request('type') == 'incoming' ? 'selected' : '' }}>Masuk</option>
                        <option value="outgoing" {{ request('type') == 'outgoing' ? 'selected' : '' }}>Keluar</option>
                    </select>
                </div>
                <div class="col-md-2 mb-3">
                    <label for="category" class="form-label">Kategori</label>
                    <select class="form-select" id="category" name="category">
                        <option value="">Semua</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 mb-3">
                    <label for="priority" class="form-label">Prioritas</label>
                    <select class="form-select" id="priority" name="priority">
                        <option value="">Semua</option>
                        <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Rendah</option>
                        <option value="normal" {{ request('priority') == 'normal' ? 'selected' : '' }}>Normal</option>
                        <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>Tinggi</option>
                        <option value="urgent" {{ request('priority') == 'urgent' ? 'selected' : '' }}>Mendesak</option>
                    </select>
                </div>
                <div class="col-md-2 mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="">Semua</option>
                        <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="sent" {{ request('status') == 'sent' ? 'selected' : '' }}>Terkirim</option>
                        <option value="received" {{ request('status') == 'received' ? 'selected' : '' }}>Diterima</option>
                        <option value="archived" {{ request('status') == 'archived' ? 'selected' : '' }}>Diarsipkan</option>
                    </select>
                </div>
                <div class="col-md-1 mb-3">
                    <label class="form-label">&nbsp;</label>
                    <div>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search"></i>
                        </button>
                        <a href="{{ route('letters.index') }}" class="btn btn-secondary">
                            <i class="bi bi-x"></i>
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Export Buttons -->
<div class="mb-3">
    <div class="btn-group" role="group">
        <a href="{{ route('letters.export.pdf', request()->all()) }}" class="btn btn-outline-danger btn-sm">
            <i class="bi bi-file-pdf"></i> Export PDF
        </a>
        <a href="{{ route('letters.export.excel', request()->all()) }}" class="btn btn-outline-success btn-sm">
            <i class="bi bi-file-excel"></i> Export Excel
        </a>
    </div>
</div>

<!-- Letters Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>
                            <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'letter_number', 'sort_order' => request('sort_order') == 'asc' ? 'desc' : 'asc']) }}" 
                               class="text-decoration-none text-dark">
                                No. Surat
                                @if(request('sort_by') == 'letter_number')
                                    <i class="bi bi-chevron-{{ request('sort_order') == 'asc' ? 'up' : 'down' }}"></i>
                                @endif
                            </a>
                        </th>
                        <th>Jenis</th>
                        <th>
                            <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'subject', 'sort_order' => request('sort_order') == 'asc' ? 'desc' : 'asc']) }}" 
                               class="text-decoration-none text-dark">
                                Subjek
                                @if(request('sort_by') == 'subject')
                                    <i class="bi bi-chevron-{{ request('sort_order') == 'asc' ? 'up' : 'down' }}"></i>
                                @endif
                            </a>
                        </th>
                        <th>Pengirim/Penerima</th>
                        <th>Kategori</th>
                        <th>Prioritas</th>
                        <th>Status</th>
                        <th>
                            <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'letter_date', 'sort_order' => request('sort_order') == 'asc' ? 'desc' : 'asc']) }}" 
                               class="text-decoration-none text-dark">
                                Tanggal
                                @if(request('sort_by') == 'letter_date')
                                    <i class="bi bi-chevron-{{ request('sort_order') == 'asc' ? 'up' : 'down' }}"></i>
                                @endif
                            </a>
                        </th>
                        <th>File</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($letters as $letter)
                    <tr>
                        <td>{{ $letter->letter_number }}</td>
                        <td>
                            <span class="badge {{ $letter->type == 'incoming' ? 'bg-info' : 'bg-warning' }}">
                                {{ $letter->type == 'incoming' ? 'Masuk' : 'Keluar' }}
                            </span>
                        </td>
                        <td>{{ Str::limit($letter->subject, 50) }}</td>
                        <td>{{ $letter->type == 'incoming' ? $letter->sender : $letter->recipient }}</td>
                        <td>
                            @if($letter->category)
                                <span class="badge" style="background-color: {{ $letter->category->color }}">
                                    {{ $letter->category->name }}
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $letter->priority_badge }} priority-badge">
                                {{ ucfirst($letter->priority) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge {{ $letter->status_badge }}">
                                {{ ucfirst($letter->status) }}
                            </span>
                        </td>
                        <td>{{ $letter->letter_date->format('d/m/Y') }}</td>
                        <td>
                            @if($letter->file_path)
                                <a href="{{ route('letters.download', $letter) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-download"></i>
                                </a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="{{ route('letters.show', $letter) }}" class="btn btn-outline-info">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('letters.edit', $letter) }}" class="btn btn-outline-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('letters.destroy', $letter) }}" method="POST" 
                                      onsubmit="return confirm('Yakin ingin menghapus surat ini?')" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center text-muted">Tidak ada data surat</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($letters->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $letters->appends(request()->query())->links() }}
        </div>
        @endif
    </div>
</div>
@endsection