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

    <div class="row justify-content-center">

        <div class="col-lg-7">

            <div class="card shadow border-0">

                <div class="card-header bg-warning">

                    <h3 class="mb-0">

                        <i class="bi bi-key-fill"></i>

                        Change Password

                    </h3>

                </div>

                <div class="card-body">

                    <form action="{{ route('profile.password.update') }}"
                          method="POST">

                        @csrf
                        @method('PUT')

                        {{-- Current Password --}}
                        <div class="mb-3">

                            <label class="form-label fw-bold">

                                Current Password

                            </label>

                            <div class="input-group">

                                <input
                                    type="password"
                                    name="current_password"
                                    id="current_password"
                                    class="form-control"
                                    required>

                                <button
                                    type="button"
                                    class="btn btn-outline-secondary"
                                    onclick="togglePassword('current_password', this)">

                                    <i class="bi bi-eye"></i>

                                </button>

                            </div>

                        </div>

                        {{-- New Password --}}
                        <div class="mb-3">

                            <label class="form-label fw-bold">

                                New Password

                            </label>

                            <div class="input-group">

                                <input
                                    type="password"
                                    name="password"
                                    id="password"
                                    class="form-control"
                                    required>

                                <button
                                    type="button"
                                    class="btn btn-outline-secondary"
                                    onclick="togglePassword('password', this)">

                                    <i class="bi bi-eye"></i>

                                </button>

                            </div>

                            <small class="text-muted">

                                Password should be at least 8 characters.

                            </small>

                            <div class="progress mt-2" style="height:8px;">

                                <div id="strengthBar"
                                     class="progress-bar"
                                     style="width:0%"></div>

                            </div>

                            <small id="strengthText"
                                   class="text-muted"></small>

                        </div>

                        {{-- Confirm Password --}}
                        <div class="mb-4">

                            <label class="form-label fw-bold">

                                Confirm Password

                            </label>

                            <div class="input-group">

                                <input
                                    type="password"
                                    name="password_confirmation"
                                    id="password_confirmation"
                                    class="form-control"
                                    required>

                                <button
                                    type="button"
                                    class="btn btn-outline-secondary"
                                    onclick="togglePassword('password_confirmation', this)">

                                    <i class="bi bi-eye"></i>

                                </button>

                            </div>

                        </div>

                        <hr>

                        <button
                            class="btn btn-success">

                            <i class="bi bi-check-circle-fill"></i>

                            Update Password

                        </button>

                        <a href="{{ route('profile.index') }}"
                           class="btn btn-secondary">

                            <i class="bi bi-arrow-left"></i>

                            Back

                        </a>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<script>

function togglePassword(id, button){

    let input = document.getElementById(id);

    let icon = button.querySelector("i");

    if(input.type === "password"){

        input.type = "text";

        icon.classList.remove("bi-eye");

        icon.classList.add("bi-eye-slash");

    }else{

        input.type = "password";

        icon.classList.remove("bi-eye-slash");

        icon.classList.add("bi-eye");

    }

}

document.getElementById('password').addEventListener('keyup', function(){

    let value = this.value;

    let bar = document.getElementById('strengthBar');

    let text = document.getElementById('strengthText');

    let strength = 0;

    if(value.length >= 8) strength++;

    if(/[A-Z]/.test(value)) strength++;

    if(/[0-9]/.test(value)) strength++;

    if(/[^A-Za-z0-9]/.test(value)) strength++;

    switch(strength){

        case 0:
        case 1:

            bar.style.width = "25%";
            bar.className = "progress-bar bg-danger";
            text.innerHTML = "Weak Password";
            break;

        case 2:

            bar.style.width = "50%";
            bar.className = "progress-bar bg-warning";
            text.innerHTML = "Medium Password";
            break;

        case 3:

            bar.style.width = "75%";
            bar.className = "progress-bar bg-info";
            text.innerHTML = "Good Password";
            break;

        case 4:

            bar.style.width = "100%";
            bar.className = "progress-bar bg-success";
            text.innerHTML = "Strong Password";
            break;

    }

});

</script>

@endsection