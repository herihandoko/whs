@extends('layouts.admin')

@section('title', 'Profile Saya')

@section('content')
<div class="content-header row">
    <div class="content-header-left col-md-9 col-12 mb-2">
        <div class="row breadcrumbs-top">
            <div class="col-12">
                <h2 class="content-header-title float-start mb-0">Account</h2>
                <div class="breadcrumb-wrapper">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">Home</a></li>
                        <li class="breadcrumb-item"><a href="#">Account Settings</a></li>
                        <li class="breadcrumb-item active">Account</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="content-body">
    <div class="row">
        <div class="col-12">
            <ul class="nav nav-pills mb-2">
                <li class="nav-item">
                    <a class="nav-link active" id="account-tab" data-bs-toggle="pill" href="#account" aria-expanded="true">
                        <i data-feather="user" class="font-medium-3 me-50"></i>
                        <span class="fw-bold">Account</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="security-tab" data-bs-toggle="pill" href="#security" aria-expanded="false">
                        <i data-feather="lock" class="font-medium-3 me-50"></i>
                        <span class="fw-bold">Security</span>
                    </a>
                </li>
            </ul>
            <div class="tab-content">
                <!-- Account Tab -->
                <div class="tab-pane fade show active" id="account" aria-labelledby="account-tab">
                    <div class="card">
                        <div class="card-header border-bottom">
                            <h4 class="card-title">Profile Details</h4>
                        </div>
                        <div class="card-body py-2 my-25">
                            @if(session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif
                            @if($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="mt-2 pt-50">
                                @csrf
                                <input type="hidden" name="delete_avatar" id="delete_avatar" value="0">
                                <input type="hidden" name="delete_signature" id="delete_signature" value="0">
                                <div class="d-flex mb-2">
                                    <a href="#" class="me-25">
                                        <img src="{{ $user->avatar ? route('test.avatar', $user->id) . '?t=' . time() : asset('app-assets/images/portrait/small/avatar-s-11.jpg') }}" id="account-upload-img" class="uploadedAvatar rounded me-50" alt="profile image" height="100" width="100">
                                    </a>
                                    <div class="d-flex align-items-end mt-75 ms-1">
                                        <div>
                                            <label for="account-upload" class="btn btn-sm btn-primary mb-75 me-75 waves-effect waves-float waves-light">Upload</label>
                                            <input type="file" id="account-upload" name="avatar" hidden accept="image/*">
                                            <button type="button" id="account-reset" class="btn btn-sm btn-outline-secondary mb-75 waves-effect">Reset</button>
                                            @if($user->avatar)
                                                <button type="button" class="btn btn-sm btn-outline-info mb-75 me-75 waves-effect" data-bs-toggle="modal" data-bs-target="#avatarModal">
                                                    <i data-feather="eye" class="font-small-4 me-25"></i> Lihat
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-danger mb-75 waves-effect" onclick="deleteAvatar()">
                                                    <i data-feather="trash-2" class="font-small-4 me-25"></i> Hapus
                                                </button>
                                            @endif
                                            <p class="mb-0">Allowed file types: png, jpg, jpeg.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 col-sm-6 mb-1">
                                        <label class="form-label" for="name">Nama</label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-12 col-sm-6 mb-1">
                                        <label class="form-label" for="email">Email</label>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" readonly>
                                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-12 col-sm-6 mb-1">
                                        <label class="form-label" for="phone">Phone Number</label>
                                        <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $user->phone) }}">
                                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-12 col-sm-6 mb-1">
                                        <label class="form-label" for="jabatan">Jabatan</label>
                                        <input type="text" class="form-control" id="jabatan" value="{{ $user->jabatan_name ?? ($user->jabatan ?? '-') }}" readonly>
                                    </div>
                                    <div class="col-12 col-sm-6 mb-1">
                                        <label class="form-label" for="lokasi">Lokasi</label>
                                        <input type="text" class="form-control" id="lokasi" value="{{ optional($user->lokasi)->lokasi_nama ?? '-' }}" readonly>
                                    </div>
                                    <div class="col-12 col-sm-6 mb-1">
                                        <label class="form-label" for="alamat">Alamat</label>
                                        <textarea class="form-control @error('alamat') is-invalid @enderror" id="alamat" name="alamat" rows="2">{{ old('alamat', $user->alamat) }}</textarea>
                                        @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>

                                <!-- Signature Upload Section -->
                                <div class="row">
                                    <div class="col-12 col-sm-6 mb-1">
                                        <label class="form-label" for="signature">Signature</label>
                                        <input type="file" class="form-control @error('signature') is-invalid @enderror" id="signature" name="signature" accept="image/*" />
                                        <small class="form-text text-muted">Upload signature dalam format JPG, PNG, atau GIF. Maksimal 2MB.</small>
                                        @error('signature')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-12 col-sm-6 mb-1">
                                        <label class="form-label">Preview Signature</label>
                                        <div id="signature-preview" class="border rounded p-2 text-center" style="min-height: 100px; background-color: #f8f9fa;">
                                            @if($user->signature)
                                                <img src="{{ route('test.signature', $user->id) . '?t=' . time() }}" class="img-fluid signature-image" style="max-height: 80px; cursor: pointer;" alt="Current Signature" data-bs-toggle="modal" data-bs-target="#signatureModal">
                                                <div class="mt-2">
                                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteSignature()">
                                                        <i data-feather="trash-2" class="font-small-4 me-25"></i> Hapus
                                                    </button>
                                                </div>
                                            @else
                                                <small class="text-muted">Belum ada signature</small>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary mt-1 me-1 waves-effect waves-float waves-light">Simpan Perubahan</button>
                                    <button type="reset" class="btn btn-outline-secondary mt-1 waves-effect">Reset</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- Security Tab -->
                <div class="tab-pane fade" id="security" aria-labelledby="security-tab">
                    <div class="card">
                        <div class="card-header border-bottom">
                            <h4 class="card-title">Change Password</h4>
                        </div>
                        <div class="card-body pt-1">
                            <form action="{{ route('profile.password.update') }}" method="POST" class="validate-form" novalidate>
                                @csrf
                                <div class="row">
                                    <div class="col-12 col-sm-6 mb-1">
                                        <label class="form-label" for="account-old-password">Current password</label>
                                        <div class="input-group form-password-toggle input-group-merge">
                                            <input type="password" class="form-control @error('current_password') is-invalid @enderror" id="account-old-password" name="current_password" placeholder="Enter current password" required>
                                            <div class="input-group-text cursor-pointer">
                                                <i data-feather="eye"></i>
                                            </div>
                                            @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 col-sm-6 mb-1">
                                        <label class="form-label" for="account-new-password">New Password</label>
                                        <div class="input-group form-password-toggle input-group-merge">
                                            <input type="password" id="account-new-password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Enter new password" required>
                                            <div class="input-group-text cursor-pointer">
                                                <i data-feather="eye"></i>
                                            </div>
                                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-6 mb-1">
                                        <label class="form-label" for="account-retype-new-password">Retype New Password</label>
                                        <div class="input-group form-password-toggle input-group-merge">
                                            <input type="password" class="form-control" id="account-retype-new-password" name="password_confirmation" placeholder="Confirm your new password" required>
                                            <div class="input-group-text cursor-pointer"><i data-feather="eye"></i></div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <p class="fw-bolder">Password requirements:</p>
                                        <ul class="ps-1 ms-25">
                                            <li class="mb-50">Minimum 8 characters long - the more, the better</li>
                                            <li class="mb-50">At least one lowercase character</li>
                                            <li>At least one number, symbol, or whitespace character</li>
                                        </ul>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-primary me-1 mt-1 waves-effect waves-float waves-light">Save changes</button>
                                        <button type="reset" class="btn btn-outline-secondary mt-1 waves-effect">Discard</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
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
                <img src="{{ $user->avatar ? route('test.avatar', $user->id) : asset('app-assets/images/portrait/small/avatar-s-11.jpg') }}" class="img-fluid" alt="Profile Picture">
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
                <img src="{{ route('test.signature', $user->id) }}" class="img-fluid" alt="Signature">
            </div>
        </div>
    </div>
</div>

@push('js')
<script>
// Avatar upload preview
$(document).on('change', '#account-upload', function(e) {
    const [file] = this.files;
    if (file) {
        $('#account-upload-img').attr('src', URL.createObjectURL(file));
    }
});
$('#account-reset').on('click', function() {
    $('#account-upload-img').attr('src', '{{ $user->avatar ? route('test.avatar', $user->id) : asset('app-assets/images/portrait/small/avatar-s-11.jpg') }}');
    $('#account-upload').val('');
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

// Delete avatar function
function deleteAvatar() {
    if (confirm('Apakah Anda yakin ingin menghapus avatar?')) {
        $('#delete_avatar').val('1');
        $('#account-upload-img').attr('src', '{{ asset('app-assets/images/portrait/small/avatar-s-11.jpg') }}');
        $('#account-upload').val('');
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
@endsection
