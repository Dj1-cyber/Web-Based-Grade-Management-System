
@extends('layouts.app')

@section('content')

<div class="container-fluid mt-4">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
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

    <div class="card shadow border-0">

        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">
                <i class="bi bi-pencil-square"></i>
                Edit My Profile
            </h3>
        </div>

        <div class="card-body">

            <form id="profileForm"
                  action="{{ route('profile.update') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="row">

                    {{-- LEFT SIDE --}}
                    <div class="col-lg-4 text-center">

                        @if($user->profile_photo)

                            <img
                                id="previewImage"
                                src="{{ asset('storage/'.$user->profile_photo) }}"
                                class="rounded-circle shadow border mb-3"
                                width="220"
                                height="220"
                                style="object-fit:cover;"
                                alt="Profile Photo">

                        @else

                            <img
                                id="previewImage"
                                src="https://ui-avatars.com/api/?background=0D6EFD&color=fff&name={{ urlencode($user->name) }}&size=220"
                                class="rounded-circle shadow border mb-3"
                                width="220"
                                height="220"
                                alt="Default Profile Photo">

                        @endif

                        <div class="mb-3">

                            <label class="form-label fw-bold">
                                Profile Photo
                            </label>

                            <input
                                type="file"
                                name="profile_photo"
                                id="profile_photo"
                                class="form-control"
                                accept=".jpg,.jpeg,.png,image/jpeg,image/png">

                            <small class="text-muted d-block mt-2">
                                JPG, JPEG or PNG (Maximum size: 15 MB)
                            </small>

                            <div id="photoError"
                                 class="alert alert-danger mt-2 text-start"
                                 style="display:none;">
                            </div>

                        </div>

                    </div>

                    {{-- RIGHT SIDE --}}
                    <div class="col-lg-8">

                        <div class="mb-3">

                            <label class="form-label fw-bold">
                                Full Name
                            </label>

                            <input
                                type="text"
                                name="name"
                                class="form-control"
                                value="{{ old('name', $user->name) }}"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label fw-bold">
                                Email Address
                            </label>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                value="{{ old('email', $user->email) }}"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label fw-bold">
                                Account Role
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="{{ ucfirst($user->role) }}"
                                readonly>

                        </div>

                        <div class="mb-3">

                            <label class="form-label fw-bold">
                                Member Since
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="{{ $user->created_at->format('d M Y') }}"
                                readonly>

                        </div>

                        <hr>

                        <button
                            type="submit"
                            class="btn btn-success">

                            <i class="bi bi-check-circle"></i>
                            Save Changes

                        </button>

                        <a href="{{ route('profile.index') }}"
                           class="btn btn-secondary">

                            <i class="bi bi-arrow-left"></i>
                            Back

                        </a>

                    </div>

                </div>

            </form>

        </div>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('profileForm');
    const photoInput = document.getElementById('profile_photo');
    const previewImage = document.getElementById('previewImage');
    const photoError = document.getElementById('photoError');

    const maxSize = 15 * 1024 * 1024; // 15 MB

    function showPhotoError(message) {
        photoError.textContent = message;
        photoError.style.display = 'block';
    }

    function clearPhotoError() {
        photoError.textContent = '';
        photoError.style.display = 'none';
    }

    photoInput.addEventListener('change', function () {

        clearPhotoError();

        const file = this.files[0];

        if (!file) {
            return;
        }

        const allowedTypes = ['image/jpeg', 'image/png'];

        if (!allowedTypes.includes(file.type)) {
            showPhotoError(
                'Invalid image format. Please select a JPG, JPEG or PNG image.'
            );

            this.value = '';
            return;
        }

        if (file.size > maxSize) {
            showPhotoError(
                'The selected image is too large. Maximum allowed size is 15 MB. Please choose a smaller image.'
            );

            this.value = '';
            return;
        }

        const reader = new FileReader();

        reader.onload = function (event) {
            previewImage.src = event.target.result;
        };

        reader.readAsDataURL(file);

    });

    form.addEventListener('submit', function (event) {

        clearPhotoError();

        const file = photoInput.files[0];

        if (file && file.size > maxSize) {
            event.preventDefault();

            showPhotoError(
                'Upload failed. Profile photo must not exceed 15 MB.'
            );

            photoInput.value = '';
        }

    });

});
</script>

@endsection
