@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="bi bi-tags"></i> Manajemen Kategori
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="{{ route('categories.create') }}" class="btn btn-sm btn-primary">
                <i class="bi bi-plus-circle"></i> Tambah Kategori
            </a>
            @if(request()->hasAny(['search', 'sort', 'status']))
            <a href="{{ route('categories.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-clockwise"></i> Reset Filter
            </a>
            @endif
            <a href="{{ route('categories.export', request()->all()) }}" class="btn btn-sm btn-outline-success">
                <i class="bi bi-download"></i> Export CSV
            </a>
        </div>
    </div>
</div>

<!-- Breadcrumb -->
<nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active" aria-current="page">Kategori</li>
    </ol>
</nav>

<!-- Alert Messages -->
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="bi bi-check-circle"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="bi bi-exclamation-circle"></i> {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if(session('info'))
<div class="alert alert-info alert-dismissible fade show" role="alert">
    <i class="bi bi-info-circle"></i> {{ session('info') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card card-stat">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title text-white-50">Total Kategori</h6>
                        <h3 class="mb-0">{{ $stats['total'] }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-tags fs-2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-stat success">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title text-white-50">Kategori Aktif</h6>
                        <h3 class="mb-0">{{ $stats['active'] }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-check-circle fs-2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-stat warning">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title text-white-50">Kategori Kosong</h6>
                        <h3 class="mb-0">{{ $stats['empty'] }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-exclamation-circle fs-2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-stat danger">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title text-white-50">Total Surat</h6>
                        <h3 class="mb-0">{{ $stats['total_letters'] }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-envelope fs-2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Search and Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('categories.index') }}" class="row g-3" id="filterForm">
            <div class="col-md-4">
                <label for="search" class="form-label">Cari Kategori</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control" id="search" name="search" 
                           value="{{ request('search') }}" placeholder="Cari berdasarkan nama atau deskripsi...">
                    @if(request('search'))
                    <button type="button" class="btn btn-outline-secondary" onclick="clearSearch()">
                        <i class="bi bi-x"></i>
                    </button>
                    @endif
                </div>
            </div>
            <div class="col-md-3">
                <label for="status" class="form-label">Status Kategori</label>
                <select class="form-select" id="status" name="status">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Kategori Aktif (Ada Surat)</option>
                    <option value="empty" {{ request('status') == 'empty' ? 'selected' : '' }}>Kategori Kosong</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="sort" class="form-label">Urutkan Berdasarkan</label>
                <select class="form-select" id="sort" name="sort">
                    <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Nama (A-Z)</option>
                    <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Nama (Z-A)</option>
                    <option value="letters_count" {{ request('sort') == 'letters_count' ? 'selected' : '' }}>Jumlah Surat (Sedikit)</option>
                    <option value="letters_count_desc" {{ request('sort') == 'letters_count_desc' ? 'selected' : '' }}>Jumlah Surat (Banyak)</option>
                    <option value="created_at" {{ request('sort') == 'created_at' ? 'selected' : '' }}>Terbaru</option>
                    <option value="created_at_desc" {{ request('sort') == 'created_at_desc' ? 'selected' : '' }}>Terlama</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-outline-primary">
                        <i class="bi bi-filter"></i> Filter
                    </button>
                    @if(request()->hasAny(['search', 'sort', 'status']))
                    <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-clockwise"></i> Reset
                    </a>
                    @endif
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Filter Info -->
@if(request()->hasAny(['search', 'status', 'sort']))
<div class="card mb-3">
    <div class="card-body py-2">
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <small class="text-muted">Filter aktif:</small>
                @if(request('search'))
                <span class="badge bg-primary">Pencarian: "{{ request('search') }}"</span>
                @endif
                @if(request('status'))
                <span class="badge bg-info">Status: {{ request('status') == 'active' ? 'Aktif' : 'Kosong' }}</span>
                @endif
                @if(request('sort') && request('sort') != 'name')
                <span class="badge bg-secondary">
                    Urutan: 
                    @switch(request('sort'))
                        @case('name_desc') Nama (Z-A) @break
                        @case('letters_count') Surat (Sedikit) @break
                        @case('letters_count_desc') Surat (Banyak) @break
                        @case('created_at') Terbaru @break
                        @case('created_at_desc') Terlama @break
                    @endswitch
                </span>
                @endif
            </div>
            <small class="text-muted">{{ $categories->total() }} hasil ditemukan</small>
        </div>
    </div>
</div>
@endif

<!-- Categories Table -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">
            <i class="bi bi-list-ul"></i> Daftar Kategori
        </h5>
        @if($categories->count() > 0)
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-sm btn-outline-danger" onclick="toggleBulkDelete()">
                <i class="bi bi-trash"></i> Hapus Terpilih
            </button>
        </div>
        @endif
    </div>
    <div class="card-body p-0">
        @if($categories->count() > 0)
            <form id="bulkDeleteForm" action="{{ route('categories.bulk-delete') }}" method="POST" style="display: none;">
                @csrf
                @method('DELETE')
            </form>
            
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th style="width: 3%">
                                <input type="checkbox" id="selectAll" class="form-check-input">
                            </th>
                            <th style="width: 5%">#</th>
                            <th style="width: 10%">Warna</th>
                            <th style="width: 25%">Nama Kategori</th>
                            <th style="width: 32%">Deskripsi</th>
                            <th style="width: 10%" class="text-center">Jumlah Surat</th>
                            <th style="width: 15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $index => $category)
                        <tr>
                            <td>
                                @if($category->letters_count == 0)
                                <input type="checkbox" name="category_ids[]" value="{{ $category->id }}" 
                                       class="form-check-input category-checkbox">
                                @endif
                            </td>
                            <td>{{ $categories->firstItem() + $index }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="badge rounded-pill me-2" 
                                         style="background-color: {{ $category->color }}; width: 20px; height: 20px;">
                                    </div>
                                    <small class="text-muted">{{ $category->color }}</small>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <strong>{{ $category->name }}</strong>
                                    @if($category->letters_count > 0)
                                    <span class="badge bg-success ms-2">Aktif</span>
                                    @else
                                    <span class="badge bg-secondary ms-2">Kosong</span>
                                    @endif
                                </div>
                                <small class="text-muted">Dibuat: {{ $category->created_at->format('d/m/Y H:i') }}</small>
                            </td>
                            <td>
                                @if($category->description)
                                    <span class="text-muted">{{ Str::limit($category->description, 120) }}</span>
                                @else
                                    <em class="text-muted">Tidak ada deskripsi</em>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($category->letters_count > 0)
                                    <span class="badge bg-primary rounded-pill">
                                        {{ number_format($category->letters_count) }} surat
                                    </span>
                                @else
                                    <span class="badge bg-secondary rounded-pill">0 surat</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('categories.edit', $category) }}" 
                                       class="btn btn-sm btn-outline-warning" 
                                       data-bs-toggle="tooltip" title="Edit Kategori">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    @if($category->letters_count == 0)
                                    <button type="button" class="btn btn-sm btn-outline-danger" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#deleteModal{{ $category->id }}"
                                            title="Hapus Kategori">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                    @else
                                    <button type="button" class="btn btn-sm btn-outline-secondary" 
                                            disabled
                                            data-bs-toggle="tooltip" 
                                            title="Tidak dapat dihapus karena masih memiliki {{ $category->letters_count }} surat">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                    @endif
                                </div>
                            </td>
                        </tr>

                        <!-- Delete Modal -->
                        <div class="modal fade" id="deleteModal{{ $category->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">
                                            <i class="bi bi-exclamation-triangle text-danger"></i> 
                                            Konfirmasi Hapus
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p>Apakah Anda yakin ingin menghapus kategori <strong>"{{ $category->name }}"</strong>?</p>
                                        <div class="alert alert-warning">
                                            <i class="bi bi-info-circle"></i>
                                            Tindakan ini tidak dapat dibatalkan!
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                            <i class="bi bi-x-circle"></i> Batal
                                        </button>
                                        <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <div class="mb-3">
                    <i class="bi bi-tags display-1 text-muted"></i>
                </div>
                @if(request()->hasAny(['search', 'status']))
                <h5 class="text-muted">Tidak ada kategori yang sesuai dengan filter</h5>
                <p class="text-muted">Coba ubah kriteria pencarian atau filter Anda</p>
                <a href="{{ route('categories.index') }}" class="btn btn-outline-primary me-2">
                    <i class="bi bi-arrow-clockwise"></i> Reset Filter
                </a>
                @else
                <h5 class="text-muted">Belum ada kategori</h5>
                <p class="text-muted">Silakan tambahkan kategori pertama Anda</p>
                @endif
                <a href="{{ route('categories.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Tambah Kategori
                </a>
            </div>
        @endif
    </div>
</div>

<!-- Pagination -->
@if($categories->hasPages())
<div class="d-flex justify-content-between align-items-center mt-4">
    <div>
        <p class="text-muted small">
            Menampilkan {{ $categories->firstItem() }} sampai {{ $categories->lastItem() }} 
            dari {{ number_format($categories->total()) }} kategori
        </p>
    </div>
    <div>
        {{ $categories->links() }}
    </div>
</div>
@endif

<!-- Bulk Delete Modal -->
<div class="modal fade" id="bulkDeleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-exclamation-triangle text-danger"></i> 
                    Konfirmasi Hapus Massal
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus <span id="selectedCount">0</span> kategori yang dipilih?</p>
                <div class="alert alert-warning">
                    <i class="bi bi-info-circle"></i>
                    Tindakan ini tidak dapat dibatalkan! Hanya kategori yang tidak memiliki surat yang akan dihapus.
                </div>
                <div id="selectedCategories" class="mt-3"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle"></i> Batal
                </button>
                <button type="button" class="btn btn-danger" id="confirmBulkDelete">
                    <i class="bi bi-trash"></i> Hapus Terpilih
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    })

    // Auto submit form when sort or status selection changes
    document.getElementById('sort').addEventListener('change', function() {
        this.form.submit();
    });

    document.getElementById('status').addEventListener('change', function() {
        this.form.submit();
    });

    // Clear search function
    function clearSearch() {
        document.getElementById('search').value = '';
        document.getElementById('filterForm').submit();
    }

    // Enter key search
    document.getElementById('search').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            this.form.submit();
        }
    });

    // Bulk delete functionality
    let bulkDeleteVisible = false;

    function toggleBulkDelete() {
        const checkboxes = document.querySelectorAll('.category-checkbox');
        const selectAllCheckbox = document.getElementById('selectAll');
        
        if (checkboxes.length === 0) {
            alert('Tidak ada kategori kosong yang dapat dihapus.');
            return;
        }

        bulkDeleteVisible = !bulkDeleteVisible;
        
        if (bulkDeleteVisible) {
            // Show checkboxes
            document.querySelector('th input[type="checkbox"]').style.display = 'block';
            checkboxes.forEach(cb => cb.style.display = 'block');
            
            // Change button text
            event.target.innerHTML = '<i class="bi bi-x"></i> Batal';
            event.target.classList.remove('btn-outline-danger');
            event.target.classList.add('btn-secondary');
        } else {
            // Hide checkboxes and reset
            document.querySelector('th input[type="checkbox"]').style.display = 'none';
            checkboxes.forEach(cb => {
                cb.style.display = 'none';
                cb.checked = false;
            });
            selectAllCheckbox.checked = false;
            
            // Change button text back
            event.target.innerHTML = '<i class="bi bi-trash"></i> Hapus Terpilih';
            event.target.classList.remove('btn-secondary');
            event.target.classList.add('btn-outline-danger');
        }
    }

    // Select all functionality
    document.getElementById('selectAll').addEventListener('change', function() {
        const checkboxes = document.querySelectorAll('.category-checkbox');
        checkboxes.forEach(cb => cb.checked = this.checked);
        updateBulkDeleteButton();
    });

    // Individual checkbox change
    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('category-checkbox')) {
            updateBulkDeleteButton();
            
            // Update select all checkbox
            const checkboxes = document.querySelectorAll('.category-checkbox');
            const checkedBoxes = document.querySelectorAll('.category-checkbox:checked');
            const selectAllCheckbox = document.getElementById('selectAll');
            
            if (checkedBoxes.length === checkboxes.length) {
                selectAllCheckbox.checked = true;
                selectAllCheckbox.indeterminate = false;
            } else if (checkedBoxes.length > 0) {
                selectAllCheckbox.checked = false;
                selectAllCheckbox.indeterminate = true;
            } else {
                selectAllCheckbox.checked = false;
                selectAllCheckbox.indeterminate = false;
            }
        }
    });

    function updateBulkDeleteButton() {
        const checkedBoxes = document.querySelectorAll('.category-checkbox:checked');
        const bulkDeleteBtn = document.querySelector('button[onclick="toggleBulkDelete()"]');
        
        if (checkedBoxes.length > 0 && bulkDeleteVisible) {
            // Show delete button
            if (!document.getElementById('executeBulkDelete')) {
                const executeBtn = document.createElement('button');
                executeBtn.id = 'executeBulkDelete';
                executeBtn.className = 'btn btn-sm btn-danger ms-2';
                executeBtn.innerHTML = `<i class="bi bi-trash"></i> Hapus (${checkedBoxes.length})`;
                executeBtn.onclick = showBulkDeleteModal;
                bulkDeleteBtn.parentNode.appendChild(executeBtn);
            } else {
                document.getElementById('executeBulkDelete').innerHTML = `<i class="bi bi-trash"></i> Hapus (${checkedBoxes.length})`;
            }
        } else {
            // Remove delete button
            const executeBtn = document.getElementById('executeBulkDelete');
            if (executeBtn) executeBtn.remove();
        }
    }

    function showBulkDeleteModal() {
        const checkedBoxes = document.querySelectorAll('.category-checkbox:checked');
        const selectedCount = checkedBoxes.length;
        
        if (selectedCount === 0) {
            alert('Pilih minimal satu kategori untuk dihapus.');
            return;
        }

        // Update modal content
        document.getElementById('selectedCount').textContent = selectedCount;
        
        // Show selected categories
        const selectedCategories = document.getElementById('selectedCategories');
        selectedCategories.innerHTML = '<strong>Kategori yang akan dihapus:</strong><ul class="mt-2">';
        
        checkedBoxes.forEach(checkbox => {
            const row = checkbox.closest('tr');
            const categoryName = row.querySelector('strong').textContent;
            selectedCategories.innerHTML += `<li>${categoryName}</li>`;
        });
        
        selectedCategories.innerHTML += '</ul>';
        
        // Show modal
        new bootstrap.Modal(document.getElementById('bulkDeleteModal')).show();
    }

    // Confirm bulk delete
    document.getElementById('confirmBulkDelete').addEventListener('click', function() {
        const checkedBoxes = document.querySelectorAll('.category-checkbox:checked');
        const form = document.getElementById('bulkDeleteForm');
        
        // Clear existing inputs
        form.querySelectorAll('input[name="category_ids[]"]').forEach(input => input.remove());
        
        // Add selected category IDs
        checkedBoxes.forEach(checkbox => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'category_ids[]';
            input.value = checkbox.value;
            form.appendChild(input);
        });
        
        // Submit form
        form.submit();
    });

    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert-dismissible');
        alerts.forEach(alert => {
            if (alert.querySelector('.btn-close')) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }
        });
    }, 5000);

    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Ctrl/Cmd + K to focus search
        if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
            e.preventDefault();
            document.getElementById('search').focus();
        }
        
        // Escape to clear search
        if (e.key === 'Escape' && document.activeElement === document.getElementById('search')) {
            clearSearch();
        }
    });

    // Show loading state for form submissions
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function() {
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';
                
                // Re-enable after 10 seconds as fallback
                setTimeout(() => {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                }, 10000);
            }
        });
    });

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        // Hide bulk delete checkboxes initially
        document.querySelector('th input[type="checkbox"]').style.display = 'none';
        document.querySelectorAll('.category-checkbox').forEach(cb => cb.style.display = 'none');
        
        // Show search hint
        const searchInput = document.getElementById('search');
        searchInput.setAttribute('title', 'Tekan Ctrl+K untuk fokus pencarian');
        
        // Auto-focus search if there's an existing search term
        if (searchInput.value) {
            searchInput.focus();
        }
    });
</script>
@endpush