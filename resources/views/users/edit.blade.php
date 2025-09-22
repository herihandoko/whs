@extends('layouts.admin')

@section('title', 'Edit User')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header border-bottom p-1">
                <div class="head-label">
                    <h4 class="mb-0">Edit User</h4>
                </div>
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('users.index') }}" class="dt-button create-new btn btn-warning">
                            <i data-feather="arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <br/>
                <form action="{{ route('users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="delete_avatar" id="delete_avatar" value="0">
                    <input type="hidden" name="delete_signature" id="delete_signature" value="0">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="name">Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required />
                                @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="email">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required />
                                @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="password">Password</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" />
                                <small class="text-muted">Kosongkan jika tidak ingin mengubah password</small>
                                @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="password_confirmation">Confirm Password</label>
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" />
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="jabatan_id">Jabatan <span class="text-danger">*</span></label>
                                <select class="form-control @error('jabatan_id') is-invalid @enderror" id="jabatan_id" name="jabatan_id" required>
                                    <option value="">Pilih Jabatan</option>
                                    @foreach($jabatan as $j)
                                    <option value="{{ $j->id }}" {{ old('jabatan_id', $user->jabatan_id) == $j->id ? 'selected' : '' }}>
                                        {{ $j->nama_jabatan }} (Level {{ $j->level }})
                                    </option>
                                    @endforeach
                                </select>
                                @error('jabatan_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="id_lokasi">Lokasi <span class="text-danger">*</span></label>
                                <select class="form-control @error('id_lokasi') is-invalid @enderror" id="id_lokasi" name="id_lokasi" required>
                                    <option value="">Pilih Lokasi</option>
                                    @foreach($lokasi as $l)
                                    <option value="{{ $l->id }}" {{ old('id_lokasi', $user->id_lokasi) == $l->id ? 'selected' : '' }}>
                                        {{ $l->lokasi_nama }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('id_lokasi')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="role">Role <span class="text-danger">*</span></label>
                                <select class="form-control @error('role') is-invalid @enderror" id="role" name="role" required>
                                    <option value="">Pilih Role</option>
                                    @foreach($roles as $role)
                                    <option value="{{ $role->name }}" {{ old('role', $user->roles->first()->name ?? '') == $role->name ? 'selected' : '' }}>
                                        {{ $role->name }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="is_attn">Attendance</label>
                                <div class="form-check form-switch">
                                    <input type="checkbox" class="form-check-input" id="is_attn" name="is_attn" value="1" {{ old('is_attn', $user->is_attn) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_attn">Aktifkan Attendance</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Avatar Upload Section -->
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-1">
                                <label class="form-label">Profile Picture</label>
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        <img src="{{ $user->avatar ? route('test.avatar', $user->id) . '?t=' . time() : asset('app-assets/images/portrait/small/avatar-s-11.jpg') }}"
                                             id="avatar-preview" class="rounded" style="width: 80px; height: 80px; object-fit: cover;" alt="Profile Picture">
                                    </div>
                                    <div>
                                        <input type="file" class="form-control @error('avatar') is-invalid @enderror" id="avatar" name="avatar" accept="image/*" />
                                        <small class="form-text text-muted">Upload avatar dalam format JPG, PNG, atau GIF. Maksimal 2MB.</small>
                                        @error('avatar')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        @if($user->avatar)
                                            <div class="mt-2">
                                                <button type="button" class="btn btn-sm btn-outline-info me-2" data-bs-toggle="modal" data-bs-target="#avatarModal">
                                                    <i data-feather="eye" class="font-small-4 me-1"></i> Lihat
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteAvatar()">
                                                    <i data-feather="trash-2" class="font-small-4 me-1"></i> Hapus
                                                </button>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Signature Upload Section -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="signature">Signature</label>
                                <input type="file" class="form-control @error('signature') is-invalid @enderror" id="signature" name="signature" accept="image/*" />
                                <small class="form-text text-muted">Upload signature dalam format JPG, PNG, atau GIF. Maksimal 2MB.</small>
                                @error('signature')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label">Preview Signature</label>
                                <div id="signature-preview" class="border rounded p-2 text-center" style="min-height: 100px; background-color: #f8f9fa;">
                                    @if($user->signature)
                                        <img src="{{ route('test.signature', $user->id) . '?t=' . time() }}" class="img-fluid signature-image" style="max-height: 80px; cursor: pointer;" alt="Current Signature" data-bs-toggle="modal" data-bs-target="#signatureModal">
                                        <div class="mt-2">
                                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteSignature()">
                                                <i data-feather="trash-2" class="font-small-4 me-1"></i> Hapus
                                            </button>
                                        </div>
                                    @else
                                        <small class="text-muted">Belum ada signature</small>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i data-feather="save" class="me-1"></i> Simpan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Avatar Modal -->
<div class="modal fade" id="avatarModal" tabindex="-1" aria-labelledby="avatarModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="avatarModalLabel">Profile Picture</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img src="{{ $user->avatar ? route('test.avatar', $user->id) . '?t=' . time() : asset('app-assets/images/portrait/small/avatar-s-11.jpg') }}" class="img-fluid" alt="Profile Picture">
            </div>
        </div>
    </div>
</div>

<!-- Signature Modal -->
<div class="modal fade" id="signatureModal" tabindex="-1" aria-labelledby="signatureModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="signatureModalLabel">Signature</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img src="{{ route('test.signature', $user->id) . '?t=' . time() }}" class="img-fluid" alt="Signature">
            </div>
        </div>
    </div>
</div>
@endsection

@push('css')
<link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/forms/select/select2.min.css') }}">
@endpush

@push('js')
<script src="{{ asset('app-assets/vendors/js/forms/select/select2.full.min.js') }}"></script>
<script>
$(document).ready(function() {
    //$('#role').select2();

    // Show validation errors with SweetAlert2
    @if ($errors->any())
        Swal.fire({
            title: 'Error Validasi!',
            html: `
                <div class="text-left">
                    <p>Mohon perbaiki error berikut:</p>
                    <ul class="text-left">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            `,
            icon: 'error',
            confirmButtonColor: '#d33',
            confirmButtonText: 'OK'
        });
    @endif

    // Show session alerts with SweetAlert2
    @if (session('success'))
        Swal.fire({
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            icon: 'success',
            confirmButtonColor: '#28a745',
            confirmButtonText: 'OK'
        });
    @endif

    @if (session('error'))
        Swal.fire({
            title: 'Error!',
            text: '{{ session('error') }}',
            icon: 'error',
            confirmButtonColor: '#d33',
            confirmButtonText: 'OK'
        });
    @endif

    // Signature preview
    $('#signature').change(function() {
        const file = this.files[0];
        const preview = $('#signature-preview');

        if (file) {
            // Check file size (2MB = 2 * 1024 * 1024 bytes)
            if (file.size > 2 * 1024 * 1024) {
                Swal.fire({
                    title: 'Error!',
                    text: 'File terlalu besar. Maksimal 2MB.',
                    icon: 'error',
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'OK'
                });
                this.value = '';
                return;
            }

            // Check file type
            if (!file.type.match('image.*')) {
                Swal.fire({
                    title: 'Error!',
                    text: 'File harus berupa gambar.',
                    icon: 'error',
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'OK'
                });
                this.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                preview.html('<img src="' + e.target.result + '" class="img-fluid" style="max-height: 80px;" alt="Signature Preview">');
            };
            reader.readAsDataURL(file);
        }
    });

    // Avatar upload preview
    $('#avatar').change(function() {
        const file = this.files[0];
        if (file) {
            // Check file size (2MB = 2 * 1024 * 1024 bytes)
            if (file.size > 2 * 1024 * 1024) {
                alert('File terlalu besar. Maksimal 2MB.');
                this.value = '';
                return;
            }

            // Check file type
            if (!file.type.match('image.*')) {
                alert('File harus berupa gambar.');
                this.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                $('#avatar-preview').attr('src', e.target.result);
            };
            reader.readAsDataURL(file);
        }
    });

    // Signature preview
    $('#signature').change(function() {
        const file = this.files[0];
        const preview = $('#signature-preview');

        if (file) {
            // Check file size (2MB = 2 * 1024 * 1024 bytes)
            if (file.size > 2 * 1024 * 1024) {
                alert('File terlalu besar. Maksimal 2MB.');
                this.value = '';
                return;
            }

            // Check file type
            if (!file.type.match('image.*')) {
                alert('File harus berupa gambar.');
                this.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                preview.html('<img src="' + e.target.result + '" class="img-fluid" style="max-height: 80px;" alt="Signature Preview">');
            };
            reader.readAsDataURL(file);
        }
    });
});

// Delete avatar function
function deleteAvatar() {
    if (confirm('Apakah Anda yakin ingin menghapus avatar?')) {
        $('#delete_avatar').val('1');
        $('#avatar-preview').attr('src', '{{ asset('app-assets/images/portrait/small/avatar-s-11.jpg') }}');
        $('#avatar').val('');
        // Hide the buttons
        $('button[onclick="deleteAvatar()"]').parent().hide();
        $('button[data-bs-target="#avatarModal"]').parent().hide();
    }
}

// Delete signature function
function deleteSignature() {
    if (confirm('Apakah Anda yakin ingin menghapus signature?')) {
        $('#delete_signature').val('1');
        $('#signature-preview').html('<small class="text-muted">Belum ada signature</small>');
        $('#signature').val('');
    }
}
</script>
@endpush
