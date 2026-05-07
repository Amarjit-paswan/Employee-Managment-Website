<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //departments
        $departments = [
            'IT Support',
            'Human Resources',
            'Digital Marketing',
            'Financial Accounting',
            'Quality Assurance'
        ];

        foreach($departments as $department){
            Department::create([
                'name' => $department
            ]);
        }
    }
}
