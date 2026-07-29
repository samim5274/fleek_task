<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Department;
use App\Models\Employee;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = Department::pluck('id', 'name');

        $employees = [
            [
                'department' => 'HR',
                'name' => 'John Doe',
                'email' => 'john@example.com',
            ],
            [
                'department' => 'Finance',
                'name' => 'Jane Smith',
                'email' => 'jane@example.com',
            ],
            [
                'department' => 'Procurement',
                'name' => 'Michael Johnson',
                'email' => 'michael@example.com',
            ],
            [
                'department' => 'IT',
                'name' => 'Sarah Williams',
                'email' => 'sarah@example.com',
            ],
            [
                'department' => 'Sales',
                'name' => 'David Brown',
                'email' => 'david@example.com',
            ],
        ];

        foreach ($employees as $employee) {
            Employee::create([
                'department_id' => $departments[$employee['department']],
                'name' => $employee['name'],
                'email' => $employee['email'],
            ]);
        }
    }
}
