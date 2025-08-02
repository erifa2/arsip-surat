@extends('layouts.app')

@section('title', 'Detail User')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Detail User</h3>
                    <div class="card-tools">
                        <a href="{{ route('users.edit', $user) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('users.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 text-center">
                            <!-- Avatar Section -->
                            <div class="mb-4">
                                @if($user->avatar)
                                    <img src="{{ Storage::url($user->avatar) }}" 
                                         alt="{{ $user->name }}" 
                                         class="img-fluid rounded-circle border"
                                         style="width: 200px; height: 200px; object-fit: cover;">
                                @else
                                    <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center mx-auto border" 
                                         style="width: 200px; height: 200px;">
                                        <i class="fas fa-user fa-5x text-white"></i>
                                    </div>
                                @endif
                            </div>
                            
                            <!-- Role Badge -->
                            <div class="mb-3">
                                <span class="badge badge-lg badge-{{ $user->role == 'admin' ? 'danger' : ($user->role == 'staff' ? 'warning' : 'info') }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </div>
                        </div>
                        
                        <div class="col-md-8">
                            <!-- User Information -->
                            <div class="table-responsive">
                                <table class="table table-borderless">
                                    <tbody>
                                        <tr>
                                            <th style="width: 30%;">
                                                <i class="fas fa-user text-muted mr-2"></i>Nama:
                                            </th>
                                            <td>{{ $user->name }}</td>
                                        </tr>
                                        <tr>
                                            <th>
                                                <i class="fas fa-envelope text-muted mr-2"></i>Email:
                                            </th>
                                            <td>{{ $user->email }}</td>
                                        </tr>
                                        <tr>
                                            <th>
                                                <i class="fas fa-user-tag text-muted mr-2"></i>Role:
                                            </th>
                                            <td>
                                                <span class="badge badge-{{ $user->role == 'admin' ? 'danger' : ($user->role == 'staff' ? 'warning' : 'info') }}">
                                                    {{ ucfirst($user->role) }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>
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
                            
                            <!-- Action Buttons -->
                            <div class="mt-4">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('users.edit', $user) }}" class="btn btn-warning">
                                        <i class="fas fa-edit"></i> Edit User
                                    </a>
                                    
                                    @if(auth()->user()->role == 'admin' && $user->id != auth()->id())
                                        <button type="button" class="btn btn-secondary" 
                                                onclick="changeRole({{ $user->id }}, '{{ $user->role }}')" 
                                                title="Ubah Role">
                                            <i class="fas fa-user-cog"></i> Ubah Role
                                        </button>
                                        
                                        <form action="{{ route('users.destroy', $user) }}" 
                                              method="POST" class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus user {{ $user->name }}? Tindakan ini tidak dapat dikembalikan!')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">
                                                <i class="fas fa-trash"></i> Hapus User
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Change Role Modal -->
<div class="modal fade" id="changeRoleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ubah Role User: {{ $user->name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="changeRoleForm">
                @csrf
                @method('PATCH')
                <div class="modal-body">
                    <div class="form-group">
                        <label>Role Saat Ini:</label>
                        <p class="font-weight-bold">{{ ucfirst($user->role) }}</p>
                    </div>
                    <div class="form-group">
                        <label>Role Baru:</label>
                        <select name="role" id="newRole" class="form-control" required>
                            <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>User</option>
                            <option value="staff" {{ $user->role == 'staff' ? 'selected' : '' }}>Staff</option>
                            <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Ubah Role</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
let currentUserId = null;

function changeRole(userId, currentRole) {
    currentUserId = userId;
    document.getElementById('newRole').value = currentRole;
    $('#changeRoleModal').modal('show');
}

document.getElementById('changeRoleForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch(`/users/${currentUserId}/change-role`, {
        method: 'PATCH',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message);
        }
        $('#changeRoleModal').modal('hide');
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat mengubah role');
    });
});
</script>
@endpush