@extends('layouts.app')



@section('title', 'Registration')



@section('content')

<div class="formContainer w-100 d-flex flex-column justify-content-center align-items-center min-vh-100">

    <div class="registration_form_box p-3 border shadow rounded bg-white w-50">

        {{-- Title --}}
        <div class="title text-center py-2 border-bottom mb-2">
            <h4 class="text-primary fs-3 fw-bold">
                @yield('title')
            </h4>
        </div>

        @if(session('success'))
            <div class="alert alert-success"> {{session('success')}} </div>
        @endif

        <form action="{{ route('register.store') }}"
              method="POST">

            @csrf

            {{-- Name --}}
            <div class="mb-2">

                <label class="form-label fw-bold">
                    Name
                </label>

                <input type="text"
                       name="name"
                       class="form-control"
                       placeholder="Enter Name"
                       value="{{ old('name') }}">

                @error('name')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror

            </div>

            {{-- Email --}}
            <div class="mb-2">

                <label class="form-label fw-bold">
                    Email
                </label>

                <input type="email"
                       name="email"
                       class="form-control"
                       placeholder="Enter Email"
                       value="{{ old('email') }}">

                @error('email')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror

            </div>

            {{-- Password --}}
            <div class="mb-2">

                <label class="form-label fw-bold">
                    Password
                </label>

                <input type="password"
                       name="password"
                       class="form-control"
                       placeholder="Enter Password">

                @error('password')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror

            </div>

            {{-- Confirm Password --}}
            <div class="mb-2">

                <label class="form-label fw-bold">
                    Confirm Password
                </label>

                <input type="password"
                       name="confirm_password"
                       class="form-control"
                       placeholder="Enter Confirm Password">


                  @error('confirm_password')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror

            </div>

            {{-- Role --}}
            <div class="mb-4">

                <label class="form-label fw-bold">
                    Role
                </label>

                <select name="role"
                        class="form-select">

                    <option value="">
                        --Select Role--
                    </option>

                    <option value="user"
                        {{ old('role') == 'user' ? 'selected' : '' }}>

                        User

                    </option>

                    <option value="admin"
                        {{ old('role') == 'admin' ? 'selected' : '' }}>

                        Admin

                    </option>

                </select>

                @error('role')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror

            </div>

            {{-- Submit Button --}}
            <div class="d-grid">

                <button type="submit"
                        class="btn btn-warning fw-bold">

                    Submit

                </button>

            </div>

        </form>

        <hr>
        <div class="d-grid">

            <a href="/" class="btn btn-primary">Login</a>
        </div>

    </div>

</div>

@endsection