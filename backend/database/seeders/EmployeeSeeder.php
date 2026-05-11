<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Employee::insert([

            [
                'name' => 'Aarav Sharma',
                'email' => 'aarav.sharma@gmail.com',
                'designation' => 'Flutter Developer',
                'joining_date' => '2017-03-15',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'Rahul Mehta',
                'email' => 'rahul.mehta@gmail.com',
                'designation' => 'Project Manager',
                'joining_date' => '2014-09-18',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'Ananya Singh',
                'email' => 'ananya.singh@gmail.com',
                'designation' => 'Business Analyst',
                'joining_date' => '2016-04-25',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'Arjun Gupta',
                'email' => 'arjun.gupta@gmail.com',
                'designation' => 'Mobile App Developer',
                'joining_date' => '2013-10-09',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'Manish Yadav',
                'email' => 'manish.yadav@gmail.com',
                'designation' => 'Team Lead',
                'joining_date' => '2015-05-28',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'Harsha Vardhan',
                'email' => 'harsha.vardhan@gmail.com',
                'designation' => 'System Administrator',
                'joining_date' => '2016-09-23',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'Vihaan Reddy',
                'email' => 'vihaan.reddy@gmail.com',
                'designation' => 'Backend Developer',
                'joining_date' => '2022-07-10',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'Kiran Patel',
                'email' => 'kiran.patel@gmail.com',
                'designation' => 'QA Engineer',
                'joining_date' => '2023-02-11',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'Pooja Nair',
                'email' => 'pooja.nair@gmail.com',
                'designation' => 'Frontend Developer',
                'joining_date' => '2021-08-19',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'Sneha Iyer',
                'email' => 'sneha.iyer@gmail.com',
                'designation' => 'Laravel Developer',
                'joining_date' => '2020-03-14',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'Neha Joshi',
                'email' => 'neha.joshi@gmail.com',
                'designation' => 'Software Engineer',
                'joining_date' => '2024-01-17',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'Aditya Verma',
                'email' => 'aditya.verma@gmail.com',
                'designation' => 'HR Manager',
                'joining_date' => '2015-06-01',
                'is_active' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'Rohan Das',
                'email' => 'rohan.das@gmail.com',
                'designation' => 'DevOps Engineer',
                'joining_date' => '2017-12-05',
                'is_active' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'Priya Kapoor',
                'email' => 'priya.kapoor@gmail.com',
                'designation' => 'Data Analyst',
                'joining_date' => '2018-06-12',
                'is_active' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}
