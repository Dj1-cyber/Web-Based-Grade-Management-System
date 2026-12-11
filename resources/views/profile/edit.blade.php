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

            <form action="{{ route('profile.update') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="row">

                    <!-- LEFT SIDE -->

                    <div class="col-lg-4 text-center">

                        @if($user->profile_photo)

                            <img
                                id="previewImage"
                                src="{{ asset('storage/'.$user->profile_photo) }}"
                                class="rounded-circle shadow border mb-3"
                                width="220"
                                height="220"
                                style="object-fit:cover;">

                        @else

                            <img
                                id="previewImage"
                                src="https://ui-avatars.com/api/?background=0D6EFD&color=fff&name={{ urlencode($user->name) }}&size=220"
                                class="rounded-circle shadow border mb-3">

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
                                accept="image/*">

                            <small class="text-muted">

                                JPG, JPEG or PNG (Max 2MB)

                            </small>

                        </div>

                    </div>

                    <!-- RIGHT SIDE -->

                    <div class="col-lg-8">

                        <div class="mb-3">

                            <label class="form-label fw-bold">

                                Full Name

                            </label>

                            <input
                                type="text"
                                name="name"
                                class="form-control"
                                value="{{ old('name',$user->name) }}"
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
                                value="{{ old('email',$user->email) }}"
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

document.getElementById('profile_photo').addEventListener('change', function(e){

    const reader = new FileReader();

    reader.onload = function(event){

        document.getElementById('previewImage').src = event.target.result;

    }

    if(e.target.files.length){

        reader.readAsDataURL(e.target.files[0]);

    }

});

</script>

@endsection