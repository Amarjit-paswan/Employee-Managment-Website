<?php

namespace App\Exports;

use App\Models\Employee;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class EmployeesExport implements FromCollection, WithHeadings, WithStyles
{
    public function collection()
    {
        return Employee::with('department')
            ->get()
            ->map(function ($employee) {

                return [

                    'Name' => $employee->name,

                    'Email' => $employee->email,

                    'Phone' => $employee->phone,

                    'Department' => $employee->department->name ?? '',

                    'Designation' => $employee->designation,

                    'Salary' => $employee->salary,

                    'Joining Date' => $employee->formatted_joining_date,

                    'Status' => ucfirst($employee->status),
                ];
            });
    }

    public function headings(): array
    {
        return [

            'Name',
            'Email',
            'Phone',
            'Department',
            'Designation',
            'Salary',
            'Joining Date',
            'Status'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [

            // first row
            1 => [

                'font' => [
                    'bold' => true
                ]

            ]

        ];
    }
}