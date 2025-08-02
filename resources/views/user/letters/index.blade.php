@extends('layouts.app')

@section('title', 'Daftar Surat')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Surat</h3>
                </div>
                
                <!-- Filters -->
                <div class="card-body border-bottom">
                    <form method="GET" action="{{ route('user.letters.index') }}" class="row g-3">
                        <div class="col-md-3">
                            <label for="search" class="form-label">Pencarian</label>
                            <input type="text" class="form-control" id="search" name="search" 
                                   value="{{ request('search') }}" placeholder="Cari nomor, subjek, pengirim...">
                        </div>
                        
                        <div class="col-md-2">
                            <label for="category_id" class="form-label">Kategori</label>
                            <select class="form-select" id="category_id" name="category_id">
                                <option value="">Semua Kategori</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-md-2">
                            <label for="type" class="form-label">Jenis Surat</label>
                            <select class="form-select" id="type" name="type">
                                <option value="">Semua Jenis</option>
                                <option value="incoming" {{ request('type') == 'incoming' ? 'selected' : '' }}>Surat Masuk</option>
                                <option value="outgoing" {{ request('type') == 'outgoing' ? 'selected' : '' }}>Surat Keluar</option>
                            </select>
                        </div>
                        
                        <div class="col-md-2">
                            <label for="priority" class="form-label">Prioritas</label>
                            <select class="form-select" id="priority" name="priority">
                                <option value="">Semua Prioritas</option>
                                <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Rendah</option>
                                <option value="normal" {{ request('priority') == 'normal' ? 'selected' : '' }}>Normal</option>
                                <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>Tinggi</option>
                                <option value="urgent" {{ request('priority') == 'urgent' ? 'selected' : '' }}>Mendesak</option>
                            </select>
                        </div>
                        
                        <div class="col-md-2">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="">Semua Status</option>
                                <option value="sent" {{ request('status') == 'sent' ? 'selected' : '' }}>Terkirim</option>
                                <option value="received" {{ request('status') == 'received' ? 'selected' : '' }}>Diterima</option>
                                <option value="archived" {{ request('status') == 'archived' ? 'selected' : '' }}>Diarsipkan</option>
                            </select>
                        </div>
                        
                        <div class="col-md-1">
                            <label class="form-label">&nbsp;</label>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Filter</button>
                            </div>
                        </div>
                    </form>
                    
                    <!-- Date Range Filter -->
                    <div class="row mt-3">
                        <div class="col-md-3">
                            <label for="date_from" class="form-label">Tanggal Dari</label>
                            <input type="date" class="form-control" id="date_from" name="date_from" 
                                   value="{{ request('date_from') }}" form="filter-form">
                        </div>
                        <div class="col-md-3">
                            <label for="date_to" class="form-label">Tanggal Sampai</label>
                            <input type="date" class="form-control" id="date_to" name="date_to" 
                                   value="{{ request('date_to') }}" form="filter-form">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">&nbsp;</label>
                            <div class="d-grid">
                                <a href="{{ route('user.letters.index') }}" class="btn btn-secondary">Reset</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Results Info -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <small class="text-muted">
                                Menampilkan {{ $letters->firstItem() ?? 0 }} - {{ $letters->lastItem() ?? 0 }} 
                                dari {{ $letters->total() }} surat
                            </small>
                        </div>
                        
                        <!-- Sort Options -->
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" 
                                    data-bs-toggle="dropdown">
                                Urutkan
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort_by' => 'letter_date', 'sort_order' => 'desc']) }}">
                                    Tanggal Terbaru</a></li>
                                <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort_by' => 'letter_date', 'sort_order' => 'asc']) }}">
                                    Tanggal Terlama</a></li>
                                <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort_by' => 'letter_number', 'sort_order' => 'asc']) }}">
                                    Nomor Surat</a></li>
                                <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort_by' => 'subject', 'sort_order' => 'asc']) }}">
                                    Subjek</a></li>
                            </ul>
                        </div>
                    </div>

                    <!-- Letters Table -->
                    @if($letters->count() > 0)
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
                                                <span class="badge {{ $letter->type === 'incoming' ? 'bg-success' : 'bg-info' }}">
                                                    {{ $letter->type === 'incoming' ? 'Masuk' : 'Keluar' }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="text-truncate" style="max-width: 200px;" title="{{ $letter->subject }}">
                                                    {{ $letter->subject }}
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
                                            <td>{{ $letter->letter_date ? $letter->letter_date->format('d/m/Y') : '-' }}</td>
                                            <td>
                                                <span class="badge {{ $letter->priority_badge }}">
                                                    {{ ucfirst($letter->priority) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge {{ $letter->status_badge }}">
                                                    {{ ucfirst($letter->status) }}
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
                            <h5 class="text-muted">Tidak ada surat ditemukan</h5>
                            <p class="text-muted">Coba ubah filter pencarian Anda</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Auto submit form when date inputs change
    document.getElementById('date_from').addEventListener('change', function() {
        this.form.submit();
    });
    
    document.getElementById('date_to').addEventListener('change', function() {
        this.form.submit();
    });
</script>
@endpush
@endsection