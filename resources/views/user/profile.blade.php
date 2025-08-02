@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Profil Saya</h3>
                </div>
                
                <form action="{{ route('users.profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="row">
                            <!-- Avatar Section -->
                            <div class="col-md-4 text-center">
                                <div class="mb-4">
                                    @if($user->avatar)
                                        <img src="{{ Storage::url($user->avatar) }}" 
                                             alt="{{ $user->name }}" 
                                             class="img-fluid rounded-circle border"
                                             style="width: 200px; height: 200px; object-fit: cover;"
                                             id="currentAvatar">
                                    @else
                                        <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center mx-auto border" 
                                             style="width: 200px; height: 200px;" id="currentAvatar">
                                            <i class="fas fa-user fa-5x text-white"></i>
                                        </div>
                                    @endif
                                </div>
                                
                                <!-- Preview New Avatar -->
                                <div id="avatarPreview" class="mb-4" style="display: none;">
                                    <img id="preview" src="" alt="Avatar Preview" 
                                         class="img-fluid rounded-circle border"
                                         style="width: 200px; height: 200px; object-fit: cover;">
                                </div>
                                
                                <div class="form-group">
                                    <label for="avatar" class="btn btn-outline-primary">
                                        <i class="fas fa-camera"></i> Ubah Avatar
                                    </label>
                                    <input type="file" class="form-control-file d-none @error('avatar') is-invalid @enderror" 
                                           id="avatar" name="avatar" accept="image/*">
                                    @error('avatar')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        Format: JPEG, PNG, JPG, GIF. Maksimal 2MB.
                                    </small>
                                </div>
                                
                                <!-- Role Badge -->
                                <div class="mt-3">
                                    <span class="badge badge-lg badge-{{ $user->role == 'admin' ? 'danger' : ($user->role == 'staff' ? 'warning' : 'info') }}">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </div>
                            </div>
                            
                            <!-- Form Section -->
                            <div class="col-md-8">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="name">Nama <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                                   id="name" name="name" value="{{ old('name', $user->name) }}" required>
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="email">Email <span class="text-danger">*</span></label>
                                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                                   id="email" name="email" value="{{ old('email', $user->email) }}" required>
                                            @error('email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="password">Password Baru</label>
                                            <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                                   id="password" name="password">
                                            @error('password')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="form-text text-muted">
                                                Kosongkan jika tidak ingin mengubah password
                                            </small>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="password_confirmation">Konfirmasi Password Baru</label>
                                            <input type="password" class="form-control" 
                                                   id="password_confirmation" name="password_confirmation">
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Account Information -->
                                <div class="row">
                                    <div class="col-12">
                                        <hr>
                                        <h5>Informasi Akun</h5>
                                        <div class="table-responsive">
                                            <table class="table table-borderless">
                                                <tbody>
                                                    <tr>
                                                        <th style="width: 30%;">
                                                            <i class="fas fa-calendar-plus text-muted mr-2"></i>Bergabung:
                                                        </th>
                                                        <td>{{ $user->created_at->format('d F Y, H:i') }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>
                                                            <i class="fas fa-calendar-edit text-muted mr-2"></i>Terakhir Update:
                                                        </th>
                                                        <td>{{ $user->updated_at->format('d F Y, H:i') }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>
                                                            <i class="fas fa-clock text-muted mr-2"></i>Bergabung Sejak:
                                                        </th>
                                                        <td>{{ $user->created_at->diffForHumans() }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Profil
                        </button>
                        <button type="reset" class="btn btn-outline-secondary">
                            <i class="fas fa-undo"></i> Reset
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('avatar').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview').src = e.target.result;
            document.getElementById('avatarPreview').style.display = 'block';
            document.getElementById('currentAvatar').style.display = 'none';
        }
        reader.readAsDataURL(file);
    } else {
        document.getElementById('avatarPreview').style.display = 'none';
        document.getElementById('currentAvatar').style.display = 'block';
    }
});

// Reset form functionality
document.querySelector('button[type="reset"]').addEventListener('click', function(e) {
    e.preventDefault();
    if (confirm('Yakin ingin mereset semua perubahan?')) {
        document.querySelector('form').reset();
        document.getElementById('avatarPreview').style.display = 'none';
        document.getElementById('currentAvatar').style.display = 'block';
    }
});
</script>
@endpush