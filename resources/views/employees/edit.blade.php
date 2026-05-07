@extends('layouts.app')

@section('title', 'Edit Employee')

@section('content')



{{-- Employee Form Container  --}}
<div class="formContainer w-100 d-flex flex-column  justify-content-center align-items-center h-100">

    <div class="w-50 mb-2">
        <a href="{{route('employee.index')}}" class="btn btn-secondary">Back</a>
    </div>
    {{-- Employee Form Box  --}}
    <div class="emp_formBox border p-3 w-50 shadow border rounded">

        {{-- Title  --}}
        <div class="title text-center py-2 border-bottom border-bottom-primary mb-2">
            <h4 class="text-primary fs-3 fw-bold">@yield('title')</h4>
        </div>

        <form action="{{ route('employee.update', $employee->id) }}" method="post" enctype="multipart/form-data">

            {{-- Success Message  --}}
            @if(session('success'))
                <div class="alert alert-success">{{ session('success')}}</div>
            @endif

            {{-- Error Message  --}}
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error')}}</div>
            @endif

            <div class="row">
                @csrf
                @method('PUT')
                <div class="col-md-6 mb-2">
                    <label for="" class="form-label fw-bold">Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Enter Name" value="{{old('name', $employee->name)}}">

                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-md-6 mb-2">
                    <label for="" class="form-label fw-bold">Email</label>
                    <input type="text" name="email" class="form-control" placeholder="Enter Email" value="{{old('email', $employee->email)}}">

                    @error('email')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-md-6 mb-2">
                    <label for="" class="form-label fw-bold">Phone</label>
                    <input type="text" name="phone" class="form-control" placeholder="Enter Phone" value="{{old('phone', $employee->phone)}}">

                    @error('phone')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-md-6 mb-2">
                    <label for="" class="form-label fw-bold">Department</label>
                    <select name="department_id" id="" class="form-select">
                        <option value="" >--Select Department--</option>
                        @foreach($departments as $department)
                            <option value="{{ $department->id }}"
                                {{ old('department_id', $employee->department_id) == $department->id ? 'selected' : '' }}>
                                {{ $department->name }}
                        </option>
                        @endforeach
                    </select>

                    @error('department_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-md-6 mb-2">
                    <label for="" class="form-label fw-bold">Designation</label>
                    <input type="text" name="designation" class="form-control" placeholder="Enter Designation" value="{{old('designation', $employee->designation)}}">

                    @error('designation')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-md-6 mb-2">
                    <label for="" class="form-label fw-bold">Salary</label>
                    <input type="text" name="salary" class="form-control" placeholder="Enter Salary" value="{{old('salary', $employee->salary)}}">

                    @error('salary')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-md-6 mb-2">
                    <label for="" class="form-label fw-bold">Joining Date</label>
                    <input type="date" name="joining_date" class="form-control" value="{{old('joining_date', $employee->joining_date)}}">

                    @error('joining_date')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-md-6 mb-2">
                    <label class="form-label fw-bold">
                        Status
                    </label>


                    <select name="status" class="form-select">

                        <option value="active"
                            {{ old('status', $employee->status) == 'active' ? 'selected' : '' }}>

                            Active

                        </option>

                        <option value="inactive"
                            {{ old('status', $employee->status) == 'inactive' ? 'selected' : '' }}>

                            Inactive

                        </option>

                    </select>


                    @error('status')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-md-12 mb-2">

                    <label for="" class="form-label fw-bold">Change Profile Img</label>
                    <input type="file" name="profile_photo" id="" class="form-control" >

                     @error('profile_photo')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="d-grid">
                    <input type="submit" value="Update" class="btn btn-warning">
                </div>
            </div>

        </form>
    </div>
    
</div>

@endsection