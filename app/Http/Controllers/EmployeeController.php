<?php

namespace App\Http\Controllers;

use App\Exports\EmployeesExport;
use App\Http\Requests\EmployeeRequest;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    // fetch departments
    $departments = Department::all();

    // employee query
    $employees = Employee::with('department')

        // search filter
        ->when($request->search, function ($query) use ($request) {

            $query->where(function ($q) use ($request) {

                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');

            });

        })

        // department filter
        ->when($request->department_id, function ($query) use ($request) {

            $query->where('department_id', $request->department_id);

        })

        // status filter
        ->when($request->status, function ($query) use ($request) {

            $query->where('status', $request->status);

        })

        ->latest()

        ->paginate(10)

        ->withQueryString();

    return view('employees.index', compact('employees', 'departments'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //fetch Department
        $departments = Department::all();

        return view('employees.create', compact('departments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EmployeeRequest $request)
    {   
        try{

            $data = $request->validated();

             // store image
            if ($request->hasFile('profile_photo')) {

                $data['profile_photo'] = $request
                    ->file('profile_photo')
                    ->store('employees', 'public');
            }

            Employee::create($data);

            return redirect()
                ->route('employee.index')
                ->with('success', 'Employee created successfully');

        }catch(\Exception $e){
            return redirect()->back()->withInput()->with('error',$e->getMessage());
        }
       


    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //fetch Department
        $departments = Department::all();

        //Employee Date
        $employee = Employee::with('department')->findOrFail($id);

        return view('employees.edit', compact('departments', 'employee'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EmployeeRequest $request, string $id)
    {
        try {

            // fetch employee
            $employee = Employee::findOrFail($id);

            // validated data
            $data = $request->validated();

            // update image if uploaded
            if ($request->hasFile('profile_photo')) {

                // delete old image
                if ($employee->profile_photo &&
                    Storage::disk('public')->exists($employee->profile_photo)) {

                    Storage::disk('public')
                        ->delete($employee->profile_photo);
                }

                // store new image
                $data['profile_photo'] = $request
                    ->file('profile_photo')
                    ->store('employees', 'public');
            }

            // update employee
            $employee->update($data);

            return redirect()
                ->route('employee.index')
                ->with('success', 'Employee updated successfully');

        } catch (\Exception $e) {

            return redirect()
                ->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {

            // fetch employee
            $employee = Employee::findOrFail($id);

            // delete image from storage
            if ($employee->profile_photo &&
                Storage::disk('public')->exists($employee->profile_photo)) {

                Storage::disk('public')
                    ->delete($employee->profile_photo);
            }

            // delete employee
            $employee->delete();

            return redirect()
                ->route('employee.index')
                ->with('success', 'Employee deleted successfully');

        } catch (\Exception $e) {

            return redirect()
                ->back()
                ->with('error', $e->getMessage());
        }
    }

    public function export()
    {
        return Excel::download(
            new EmployeesExport,
            'employees.xlsx'
        );
    }
}
