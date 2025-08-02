```php
{{-- resources/views/staff/letters/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Tambah Surat - Staff')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-plus me-2"></i>
                        Tambah Surat Baru
                    </h5>
                    <a href="{{ route('staff.letters.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>
                        Kembali
                    </a>
                </div>

                <div class="card-body">
                    <form action="{{ route('staff.letters.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row">
                            {{-- Left Column --}}
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="letter_number" class="form-label">Nomor Surat <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('letter_number') is-invalid @enderror" 
                                           id="letter_number" name="letter_number" value="{{ old('letter_number') }}" required>
                                    @error('letter_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="type" class="form-label">Jenis Surat <span class="text-danger">*</span></label>
                                    <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                                        <option value="">Pilih Jenis</option>
                                        <option value="incoming" {{ old('type') == 'incoming' ? 'selected' : '' }}>Surat Masuk</option>
                                        <option value="outgoing" {{ old('type') == 'outgoing' ? 'selected' : '' }}>Surat Keluar</option>
                                    </select>
                                    @error('type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="subject" class="form-label">Perihal <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('subject') is-invalid @enderror" 
                                           id="subject" name="subject" value="{{ old('subject') }}" required>
                                    @error('subject')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3" id="sender-field">
                                    <label for="sender" class="form-label">Pengirim</label>
                                    <input type="text" class="form-control @error('sender') is-invalid @enderror" 
                                           id="sender" name="sender" value="{{ old('sender') }}">
                                    @error('sender')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3" id="recipient-field">
                                    <label for="recipient" class="form-label">Penerima</label>
                                    <input type="text" class="form-control @error('recipient') is-invalid @enderror" 
                                           id="recipient" name="recipient" value="{{ old('recipient') }}">
                                    @error('recipient')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="category_id" class="form-label">Kategori</label>
                                    <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id">
                                        <option value="">Pilih Kategori</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Right Column --}}
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="letter_date" class="form-label">Tanggal Surat <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('letter_date') is-invalid @enderror" 
                                           id="letter_date" name="letter_date" value="{{ old('letter_date') }}" required>
                                    @error('letter_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3" id="received-date-field" style="display: none;">
                                    <label for="received_date" class="form-label">Tanggal Diterima</label>
                                    <input type="date" class="form-control @error('received_date') is-invalid @enderror" 
                                           id="received_date" name="received_date" value="{{ old('received_date') }}">
                                    @error('received_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="priority" class="form-label">Prioritas <span class="text-danger">*</span></label>
                                    <select class="form-select @error('priority') is-invalid @enderror" id="priority" name="priority" required>
                                        <option value="">Pilih Prioritas</option>
                                        <option value="low" {{ old('priority', $letter->priority) == 'low' ? 'selected' : '' }}>Rendah</option>
                                        <option value="normal" {{ old('priority', $letter->priority) == 'normal' ? 'selected' : '' }}>Normal</option>
                                        <option value="high" {{ old('priority', $letter->priority) == 'high' ? 'selected' : '' }}>Tinggi</option>
                                        <option value="urgent" {{ old('priority', $letter->priority) == 'urgent' ? 'selected' : '' }}>Mendesak</option>
                                    </select>
                                    @error('priority')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                        <option value="">Pilih Status</option>
                                        <option value="draft" {{ old('status', $letter->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                                        <option value="sent" {{ old('status', $letter->status) == 'sent' ? 'selected' : '' }}>Terkirim</option>
                                        <option value="received" {{ old('status', $letter->status) == 'received' ? 'selected' : '' }}>Diterima</option>
                                        <option value="archived" {{ old('status', $letter->status) == 'archived' ? 'selected' : '' }}>Diarsipkan</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Current File Info --}}
                                @if($letter->file_path)
                                <div class="mb-3">
                                    <label class="form-label">File Saat Ini</label>
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-file-alt text-success me-2"></i>
                                        <span>{{ $letter->file_name }}</span>
                                        <a href="{{ route('staff.letters.download', $letter) }}" 
                                           class="btn btn-sm btn-outline-success ms-2" title="Download">
                                            <i class="fas fa-download"></i>
                                        </a>
                                    </div>
                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox" id="remove_file" name="remove_file" value="1">
                                        <label class="form-check-label text-danger" for="remove_file">
                                            Hapus file ini
                                        </label>
                                    </div>
                                </div>
                                @endif

                                <div class="mb-3">
                                    <label for="file" class="form-label">
                                        {{ $letter->file_path ? 'Ganti File' : 'Lampiran' }}
                                    </label>
                                    <input type="file" class="form-control @error('file') is-invalid @enderror" 
                                           id="file" name="file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                    <small class="form-text text-muted">Format: PDF, DOC, DOCX, JPG, JPEG, PNG. Maksimal 10MB.</small>
                                    @error('file')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Content and Notes --}}
                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="content" class="form-label">Isi Surat</label>
                                    <textarea class="form-control @error('content') is-invalid @enderror" 
                                              id="content" name="content" rows="5">{{ old('content', $letter->content) }}</textarea>
                                    @error('content')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="notes" class="form-label">Catatan</label>
                                    <textarea class="form-control @error('notes') is-invalid @enderror" 
                                              id="notes" name="notes" rows="3">{{ old('notes', $letter->notes) }}</textarea>
                                    @error('notes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Submit Buttons --}}
                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('staff.letters.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-times me-1"></i>
                                        Batal
                                    </a>
                                    <div>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-1"></i>
                                            Update Surat
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const typeSelect = document.getElementById('type');
    const senderField = document.getElementById('sender-field');
    const recipientField = document.getElementById('recipient-field');
    const receivedDateField = document.getElementById('received-date-field');

    function toggleFields() {
        const type = typeSelect.value;
        
        if (type === 'incoming') {
            senderField.style.display = 'block';
            receivedDateField.style.display = 'block';
            recipientField.style.display = 'none';
        } else if (type === 'outgoing') {
            recipientField.style.display = 'block';
            senderField.style.display = 'none';
            receivedDateField.style.display = 'none';
        } else {
            senderField.style.display = 'block';
            recipientField.style.display = 'block';
            receivedDateField.style.display = 'none';
        }
    }

    typeSelect.addEventListener('change', toggleFields);
    toggleFields(); // Initial call
});
</script>
@endpush
@endsection
```