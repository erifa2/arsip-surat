```php
{{-- resources/views/staff/letters/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Detail Surat - Staff')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-eye me-2"></i>
                        Detail Surat: {{ $letter->letter_number }}
                    </h5>
                    <div class="btn-group">
                        <a href="{{ route('staff.letters.edit', $letter) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-1"></i>
                            Edit
                        </a>
                        @if($letter->file_path)
                            <a href="{{ route('staff.letters.download', $letter) }}" class="btn btn-success">
                                <i class="fas fa-download me-1"></i>
                                Download
                            </a>
                        @endif
                        <a href="{{ route('staff.letters.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>
                            Kembali
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        {{-- Left Column --}}
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td width="30%" class="fw-bold">Nomor Surat:</td>
                                    <td>{{ $letter->letter_number }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Jenis:</td>
                                    <td>
                                        <span class="badge {{ $letter->type == 'incoming' ? 'bg-success' : 'bg-primary' }}">
                                            {{ $letter->type == 'incoming' ? 'Surat Masuk' : 'Surat Keluar' }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Perihal:</td>
                                    <td>{{ $letter->subject }}</td>
                                </tr>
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
                                <tr>
                                    <td class="fw-bold">Kategori:</td>
                                    <td>
                                        @if($letter->category)
                                            <span class="badge" style="background-color: {{ $letter->category->color }};">
                                                {{ $letter->category->name }}
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>

                        {{-- Right Column --}}
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td width="30%" class="fw-bold">Tanggal Surat:</td>
                                    <td>{{ $letter->letter_date->format('d F Y') }}</td>
                                </tr>
                                @if($letter->received_date)
                                <tr>
                                    <td class="fw-bold">Tanggal Diterima:</td>
                                    <td>{{ $letter->received_date->format('d F Y') }}</td>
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
                                    <td class="fw-bold">Lampiran:</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-file-alt text-success me-2"></i>
                                            <span>{{ $letter->file_name }}</span>
                                            <small class="text-muted ms-2">({{ number_format($letter->file_size / 1024, 2) }} KB)</small>
                                        </div>
                                    </td>
                                </tr>
                                @endif
                                <tr>
                                    <td class="fw-bold">Dibuat:</td>
                                    <td>
                                        {{ $letter->created_at->format('d F Y, H:i') }}
                                        @if($letter->creator)
                                            <br><small class="text-muted">oleh {{ $letter->creator->name }}</small>
                                        @endif
                                    </td>
                                </tr>
                                @if($letter->updated_at != $letter->created_at)
                                <tr>
                                    <td class="fw-bold">Diupdate:</td>
                                    <td>
                                        {{ $letter->updated_at->format('d F Y, H:i') }}
                                        @if($letter->updater)
                                            <br><small class="text-muted">oleh {{ $letter->updater->name }}</small>
                                        @endif
                                    </td>
                                </tr>
                                @endif
                            </table>
                        </div>
                    </div>

                    {{-- Content --}}
                    @if($letter->content)
                    <div class="row mt-4">
                        <div class="col-12">
                            <h6 class="fw-bold">Isi Surat:</h6>
                            <div class="border rounded p-3 bg-light">
                                {!! nl2br(e($letter->content)) !!}
                            </div>
                        </div>
                    </div>
                    @endif

                    {{-- Notes --}}
                    @if($letter->notes)
                    <div class="row mt-4">
                        <div class="col-12">
                            <h6 class="fw-bold">Catatan:</h6>
                            <div class="border rounded p-3 bg-warning bg-opacity-10">
                                {!! nl2br(e($letter->notes)) !!}
                            </div>
                        </div>
                    </div>
                    @endif

                    {{-- Quick Actions --}}
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-between">
                                <div class="btn-group">
                                    <button type="button" class="btn btn-outline-primary" onclick="updateStatus()">
                                        <i class="fas fa-edit me-1"></i>
                                        Ubah Status
                                    </button>
                                    <button type="button" class="btn btn-outline-warning" onclick="updatePriority()">
                                        <i class="fas fa-flag me-1"></i>
                                        Ubah Prioritas
                                    </button>
                                </div>
                                <form action="{{ route('staff.letters.destroy', $letter) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus surat ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger">
                                        <i class="fas fa-trash me-1"></i>
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Status Update Modal --}}
<div class="modal fade" id="statusModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ubah Status</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <select class="form-select" id="newStatus">
                    <option value="draft" {{ $letter->status == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="sent" {{ $letter->status == 'sent' ? 'selected' : '' }}>Terkirim</option>
                    <option value="received" {{ $letter->status == 'received' ? 'selected' : '' }}>Diterima</option>
                    <option value="archived" {{ $letter->status == 'archived' ? 'selected' : '' }}>Diarsipkan</option>
                </select>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" onclick="saveStatus()">Simpan</button>
            </div>
        </div>
    </div>
</div>

{{-- Priority Update Modal --}}
<div class="modal fade" id="priorityModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ubah Prioritas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <select class="form-select" id="newPriority">
                    <option value="low" {{ $letter->priority == 'low' ? 'selected' : '' }}>Rendah</option>
                    <option value="normal" {{ $letter->priority == 'normal' ? 'selected' : '' }}>Normal</option>
                    <option value="high" {{ $letter->priority == 'high' ? 'selected' : '' }}>Tinggi</option>
                    <option value="urgent" {{ $letter->priority == 'urgent' ? 'selected' : '' }}>Mendesak</option>
                </select>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" onclick="savePriority()">Simpan</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function updateStatus() {
    const modal = new bootstrap.Modal(document.getElementById('statusModal'));
    modal.show();
}

function updatePriority() {
    const modal = new bootstrap.Modal(document.getElementById('priorityModal'));
    modal.show();
}

function saveStatus() {
    const newStatus = document.getElementById('newStatus').value;
    
    fetch(`{{ route('staff.letters.update-status', $letter) }}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ status: newStatus })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Gagal mengupdate status');
        }
    });
}

function savePriority() {
    const newPriority = document.getElementById('newPriority').value;
    
    fetch(`{{ route('staff.letters.update-priority', $letter) }}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ priority: newPriority })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Gagal mengupdate prioritas');
        }
    });
}
</script>
@endpush
@endsection
```