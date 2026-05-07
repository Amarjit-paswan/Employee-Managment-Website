@extends('layouts.app')

@section('title', 'Login')

@section('content')

<div class="container min-vh-100 d-flex justify-content-center align-items-center">

    <div class="card shadow p-4 w-50">

         {{-- Title --}}
        <div class="title text-center py-2 border-bottom mb-2">
            <h4 class="text-primary fs-3 fw-bold">
                @yield('title')
            </h4>
        </div>

         @if(session('success'))
            <div class="alert alert-success"> {{session('success')}} </div>
        @endif

        <form action="{{ route('login.submit') }}"
              method="POST">

            @csrf

            {{-- Email --}}
            <div class="mb-3">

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
            <div class="mb-3">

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

            <div class="d-grid">

                <button type="submit"
                        class="btn btn-warning">

                    Login

                </button>

            </div>

        </form>

        <hr>
            <div class="d-grid">
    
                <a href="{{route('register.index')}}" class="btn btn-primary">Register</a>
            </div>
    </div>


</div>

@endsection