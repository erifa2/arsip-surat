@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="bi bi-plus-circle"></i> Tambah Kategori
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="{{ route('categories.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
</div>

<!-- Breadcrumb -->
<nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('categories.index') }}">Kategori</a></li>
        <li class="breadcrumb-item active" aria-current="page">Tambah</li>
    </ol>
</nav>

<div class="row">
    <div class="col-md-8 mx-auto">
        <!-- Form Card -->
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0">
                    <i class="bi bi-plus-square"></i> Form Tambah Kategori
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('categories.store') }}" method="POST" x-data="categoryForm()">
                    @csrf
                    
                    <!-- Name Field -->
                    <div class="mb-3">
                        <label for="name" class="form-label required">
                            Nama Kategori <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control @error('name') is-invalid @enderror" 
                               id="name" 
                               name="name" 
                               value="{{ old('name') }}" 
                               placeholder="Masukkan nama kategori..."
                               required
                               maxlength="255">
                        @error('name')
                            <div class="invalid-feedback">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror
                        <div class="form-text">
                            <i class="bi bi-info-circle"></i> Nama kategori harus unik dan maksimal 255 karakter
                        </div>
                    </div>

                    <!-- Description Field -->
                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" 
                                  name="description" 
                                  rows="4"
                                  placeholder="Masukkan deskripsi kategori (opsional)...">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror
                        <div class="form-text">
                            <i class="bi bi-info-circle"></i> Deskripsi kategori untuk memudahkan identifikasi
                        </div>
                    </div>

                    <!-- Color Field -->
                    <div class="mb-4">
                        <label for="color" class="form-label required">
                            Warna Kategori <span class="text-danger">*</span>
                        </label>
                        <div class="row">
                            <div class="col-md-3">
                                <input type="color" 
                                       class="form-control form-control-color @error('color') is-invalid @enderror" 
                                       id="color" 
                                       name="color" 
                                       value="{{ old('color', '#007bff') }}"
                                       x-model="selectedColor"
                                       required>
                            </div>
                            <div class="col-md-9">
                                <input type="text" 
                                       class="form-control @error('color') is-invalid @enderror" 
                                       placeholder="#007bff"
                                       x-model="selectedColor"
                                       pattern="^#[a-fA-F0-9]{6}$"
                                       maxlength="7">
                                @error('color')
                                    <div class="invalid-feedback">
                                        <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        <div class="form-text">
                            <i class="bi bi-info-circle"></i> Pilih warna untuk identifikasi visual kategori
                        </div>
                        
                        <!-- Color Preview -->
                        <div class="mt-3">
                            <div class="d-flex align-items-center">
                                <span class="me-2">Preview:</span>
                                <span class="badge rounded-pill px-3 py-2" 
                                      :style="'background-color: ' + selectedColor + '; color: ' + getContrastColor(selectedColor)">
                                    <span x-text="document.getElementById('name').value || 'Nama Kategori'"></span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Predefined Colors -->
                    <div class="mb-4">
                        <label class="form-label">Warna Cepat</label>
                        <div class="d-flex flex-wrap gap-2">
                            <template x-for="color in predefinedColors" :key="color">
                                <button type="button" 
                                        class="btn btn-sm rounded-circle p-0"
                                        :style="'background-color: ' + color + '; width: 40px; height: 40px; border: 2px solid ' + (selectedColor === color ? '#000' : '#ccc')"
                                        @click="selectedColor = color"
                                        :title="color">
                                </button>
                            </template>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Simpan Kategori
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Help Card -->
        <div class="card mt-4">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="bi bi-question-circle"></i> Bantuan
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6><i class="bi bi-info-circle text-info"></i> Tips Penamaan</h6>
                        <ul class="small">
                            <li>Gunakan nama yang singkat dan jelas</li>
                            <li>Hindari karakter khusus</li>
                            <li>Maksimal 255 karakter</li>
                            <li>Nama harus unik</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6><i class="bi bi-palette text-success"></i> Tips Warna</h6>
                        <ul class="small">
                            <li>Pilih warna yang mudah dibedakan</li>
                            <li>Gunakan warna kontras dengan background</li>
                            <li>Konsisten dengan tema aplikasi</li>
                            <li>Format harus dalam HEX (#xxxxxx)</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function categoryForm() {
        return {
            selectedColor: '{{ old('color', '#007bff') }}',
            predefinedColors: [
                '#007bff', '#6c757d', '#28a745', '#dc3545', '#ffc107', '#17a2b8',
                '#6f42c1', '#e83e8c', '#fd7e14', '#20c997', '#6610f2', '#d63384',
                '#198754', '#0d6efd', '#dc3545', '#ffc107', '#0dcaf0', '#6c757d'
            ],
            
            getContrastColor(hexcolor) {
                // Convert hex to RGB
                const r = parseInt(hexcolor.substr(1, 2), 16);
                const g = parseInt(hexcolor.substr(3, 2), 16);
                const b = parseInt(hexcolor.substr(5, 2), 16);
                
                // Calculate luminance
                const luminance = (0.299 * r + 0.587 * g + 0.114 * b) / 255;
                
                // Return black or white based on luminance
                return luminance > 0.5 ? '#000000' : '#ffffff';
            }
        }
    }

    // Form validation
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.querySelector('form');
        const nameInput = document.getElementById('name');
        const colorInput = document.getElementById('color');
        
        form.addEventListener('submit', function(e) {
            let isValid = true;
            
            // Validate name
            if (nameInput.value.trim() === '') {
                isValid = false;
                nameInput.classList.add('is-invalid');
            } else {
                nameInput.classList.remove('is-invalid');
            }
            
            // Validate color format
            const colorPattern = /^#[a-fA-F0-9]{6}$/;
            if (!colorPattern.test(colorInput.value)) {
                isValid = false;
                colorInput.classList.add('is-invalid');
            } else {
                colorInput.classList.remove('is-invalid');
            }
            
            if (!isValid) {
                e.preventDefault();
            }
        });
    });
</script>
@endpush