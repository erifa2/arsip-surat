@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Edit Surat</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('letters.index') }}" class="btn btn-sm btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('letters.update', $letter) }}" method="POST" enctype="multipart/form-data" 
                      x-data="letterForm()">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="letter_number" class="form-label">Nomor Surat <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('letter_number') is-invalid @enderror" 
                                   id="letter_number" name="letter_number" 
                                   value="{{ old('letter_number', $letter->letter_number) }}" required>
                            @error('letter_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="type" class="form-label">Jenis Surat <span class="text-danger">*</span></label>
                            <select class="form-select @error('type') is-invalid @enderror" 
                                    id="type" name="type" x-model="formData.type" required>
                                <option value="">Pilih Jenis</option>
                                <option value="incoming" {{ old('type', $letter->type) == 'incoming' ? 'selected' : '' }}>Surat Masuk</option>
                                <option value="outgoing" {{ old('type', $letter->type) == 'outgoing' ? 'selected' : '' }}>Surat Keluar</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="subject" class="form-label">Subjek Surat <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('subject') is-invalid @enderror" 
                               id="subject" name="subject" value="{{ old('subject', $letter->subject) }}" required>
                        @error('subject')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3" x-show="formData.type === 'incoming'">
                            <label for="sender" class="form-label">Pengirim</label>
                            <input type="text" class="form-control @error('sender') is-invalid @enderror" 
                                   id="sender" name="sender" value="{{ old('sender', $letter->sender) }}">
                            @error('sender')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3" x-show="formData.type === 'outgoing'">
                            <label for="recipient" class="form-label">Penerima</label>
                            <input type="text" class="form-control @error('recipient') is-invalid @enderror" 
                                   id="recipient" name="recipient" value="{{ old('recipient', $letter->recipient) }}">
                            @error('recipient')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="letter_date" class="form-label">Tanggal Surat <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('letter_date') is-invalid @enderror" 
                                   id="letter_date" name="letter_date" 
                                   value="{{ old('letter_date', $letter->letter_date->format('Y-m-d')) }}" required>
                            @error('letter_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3" x-show="formData.type === 'incoming'">
                            <label for="received_date" class="form-label">Tanggal Diterima</label>
                            <input type="date" class="form-control @error('received_date') is-invalid @enderror" 
                                   id="received_date" name="received_date" 
                                   value="{{ old('received_date', $letter->received_date?->format('Y-m-d')) }}">
                            @error('received_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="category_id" class="form-label">Kategori</label>
                            <select class="form-select @error('category_id') is-invalid @enderror" 
                                    id="category_id" name="category_id">
                                <option value="">Pilih Kategori</option>
                                @foreach($categories as $category)
                                <option value="{{ $category->id }}" 
                                        {{ old('category_id', $letter->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="priority" class="form-label">Prioritas <span class="text-danger">*</span></label>
                            <select class="form-select @error('priority') is-invalid @enderror" 
                                    id="priority" name="priority" required>
                                <option value="low" {{ old('priority', $letter->priority) == 'low' ? 'selected' : '' }}>Rendah</option>
                                <option value="normal" {{ old('priority', $letter->priority) == 'normal' ? 'selected' : '' }}>Normal</option>
                                <option value="high" {{ old('priority', $letter->priority) == 'high' ? 'selected' : '' }}>Tinggi</option>
                                <option value="urgent" {{ old('priority', $letter->priority) == 'urgent' ? 'selected' : '' }}>Mendesak</option>
                            </select>
                            @error('priority')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror" 
                                    id="status" name="status" required>
                                <option value="draft" {{ old('status', $letter->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="sent" {{ old('status', $letter->status) == 'sent' ? 'selected' : '' }}>Terkirim</option>
                                <option value="received" {{ old('status', $letter->status) == 'received' ? 'selected' : '' }}>Diterima</option>
                                <option value="archived" {{ old('status', $letter->status) == 'archived' ? 'selected' : '' }}>Diarsipkan</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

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

                    @if($letter->file_path)
                    <div class="mb-3">
                        <label class="form-label">File Saat Ini</label>
                        <div class="d-flex align-items-center">
                            <a href="{{ route('letters.download', $letter) }}" class="btn btn-sm btn-outline-primary me-2">
                                <i class="bi bi-download"></i> {{ $letter->file_name }}
                            </a>
                            <small class="text-muted">({{ number_format($letter->file_size / 1024, 2) }} KB)</small>
                        </div>
                    </div>
                    @endif

                    <div class="mb-3">
                        <label for="file" class="form-label">Upload File Baru (Opsional)</label>
                        <input type="file" class="form-control @error('file') is-invalid @enderror" 
                               id="file" name="file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                        <div class="form-text">Format yang diperbolehkan: PDF, DOC, DOCX, JPG, JPEG, PNG. Maksimal 10MB.</div>
                        @error('file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Update Surat
                        </button>
                        <a href="{{ route('letters.index') }}" class="btn btn-secondary">
                            <i class="bi bi-x"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-info-circle"></i> Informasi Surat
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
                        <td><strong>Terakhir diupdate:</strong></td>
                        <td>{{ $letter->updater->name }} <br> {{ $letter->updated_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function letterForm() {
    return {
        formData: {
            type: '{{ old('type', $letter->type) }}'
        }
    }
}
</script>
@endpush
@endsection