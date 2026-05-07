@extends('layouts.app')

@section('title', 'Employees List')

@section('navbar')
    @include('navbar')
@endsection

@section('content')

{{-- Employee List Container  --}}
<div class="employee_container w-100 d-flex   justify-content-center align-items-center h-100">

    <div class="employee_box shadow p-3 rounded w-75">

        @if(session('success'))
            <div class="alert alert-success"> {{session('success')}} </div>
        @endif
        <div class="d-flex justify-content-between mb-3">
            {{-- Title  --}}
            <div class="title text-start">
                <h3 class="fw-bold text-primary">Employee List</h3>
            </div>

            <div class="buttons">

                @if(auth()->user()->role == 'admin')

                <a href="{{route('employee.export')}}" class="btn btn-warning">Export in Excel</a>

                @endif

                @if(auth()->user()->role == 'admin')

                    <a href="{{ route('employee.create') }}"
                    class="btn btn-primary">

                        Add Employee

                    </a>

                @endif
            </div>
    
        </div>

        {{-- Filter Container  --}}
        <div class="filter_container p-2">

            <form action="{{ route('employee.index') }}"
                method="GET"
                class="row">

                <div class="col-md-3">

                    <input type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search by email/name"
                        value="{{ request('search') }}">

                </div>

                <div class="col-md-3">

                    <select name="department_id"
                            class="form-select">

                        <option value="">
                            --Select Department--
                        </option>

                        @foreach($departments as $department)

                            <option value="{{ $department->id }}"
                                {{ request('department_id') == $department->id ? 'selected' : '' }}>

                                {{ $department->name }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="col-md-2">

                    <select name="status"
                            class="form-select">

                        <option value="">
                            --Select Status--
                        </option>

                        <option value="active"
                            {{ request('status') == 'active' ? 'selected' : '' }}>

                            Active

                        </option>

                        <option value="inactive"
                            {{ request('status') == 'inactive' ? 'selected' : '' }}>

                            Inactive

                        </option>

                    </select>

                </div>

                <div class="col-md-2">

                    <div class="d-grid">

                        <button type="submit"
                                class="btn btn-danger">

                            Filter

                        </button>

                    </div>

                </div>

                <div class="col-md-2">
                    <button type="button"
                        class="btn btn-secondary w-100"
                        onclick="resetFilters()">

                    Reset

                </button>
                </div>

            </form>

        </div>

        {{-- Employee List  --}}
        <div class="table-responsive ">
            <table class="table align-middle">
                <thead class="table-dark">
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Department</th>
                    <th>Designation</th>
                    <th>Salary</th>
                    <th>Joining Date</th>
                    <th>Status</th>

                    @if(auth()->user()->role == 'admin')

                    <th>Action</th>

                    @endif
                </thead>
    
                <tbody>

                    @if(count($employees) > 0)
                        @foreach($employees as $key => $employee)
                    <tr>

                        <td>{{ $key + 1 }}</td>
                        <td class="d-flex justify-content-start align-items-center gap-2">

                            {{-- Profile Img  --}}
                            @if($employee->profile_photo)
                                <div class="profile_photo  rounded-circle overflow-hidden"  style="width: 50px; height: 50px;">
                                    <img src="{{ asset('storage/'. $employee->profile_photo) }}" class="w-100 h-100">
                                </div>
                            @endif
                            
                            {{ $employee->name }}
                        </td>
                        <td>{{ $employee->email }}</td>
                        <td>{{ $employee->department->name }}</td>
                        <td>{{ $employee->designation }}</td>
                        <td>{{ $employee->salary }}</td>
                        <td>{{ $employee->formatted_joining_date }}</td>
                        <td>{{ $employee->formatted_status }}</td>

                        @if(auth()->user()->role == 'admin')

                        <td>
                            <a href="{{route('employee.edit', $employee->id)}}" class="btn btn-primary">Edit</a>
                            <form action="{{ route('employee.destroy', $employee->id) }}"
                                method="POST"
                                class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-danger"
                                        onclick="return confirm('Are you sure you want to delete this employee?')">

                                    Delete

                                </button>

                            </form>
                        </td>

                        @endif
                        

                    </tr>
                        @endforeach
                    @else

                        <tr>
                            <td colspan="8" class="text-danger fw-bold fs-3 text-center">No employees data exists</td>
                        </tr>

                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>

    function resetFilters()
    {
        window.location.href = "{{ route('employee.index') }}";
    }

</script>


@endsection