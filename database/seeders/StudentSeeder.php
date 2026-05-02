<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\student;
use Illuminate\Support\Facades\File;
class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $json = File::get(path:'database/json/students.json');

        $students= collect(json_decode($json));

        $students->each(function($students){
                student::create([
                    'name' => $students->name, 
                    'email' => $students->email,
                    'age' => $students->age,
                    'city' => $students->city
                ]);
        });
        
        



        /* given example using array in same file 
        $students = collect([
            [
                'name'  => 'sonu',
                'email' => 'sonu@gmail.com',
                'age'   => 22,
                'city'  => 'Mumbai'
            ],
            [
                'name'  => 'Anjali',
                'email' => 'anjali@gmail.com',
                'age'   => 24,
                'city'  => 'Pune'
            ],
            [
                'name'  => 'aki',
                'email' => 'aki@gmail.com',
                'age'   => 21,
                'city'  => 'Nagpur'
            ],
            [
                'name'  => 'Rahul',
                'email' => 'rahul@gmail.com',
                'age'   => 25,
                'city'  => 'Delhi'
            ],
            [
                'name'  => 'Priya',
                'email' => 'priya@gmail.com',
                'age'   => 23,
                'city'  => 'Bengaluru'
            ],
            [
                'name'  => 'Amit',
                'email' => 'amit@gmail.com',
                'age'   => 26,
                'city'  => 'Indore'
            ],
            [
                'name'  => 'Sneha',
                'email' => 'sneha@gmail.com',
                'age'   => 22,
                'city'  => 'Nashik'
            ],
            [
                'name'  => 'Vikas',
                'email' => 'vikas@gmail.com',
                'age'   => 27,
                'city'  => 'Jaipur'
            ],
            [
                'name'  => 'Neha',
                'email' => 'neha@gmail.com',
                'age'   => 24,
                'city'  => 'Bhopal'
            ],
            [
                'name'  => 'Rohit',
                'email' => 'rohit@gmail.com',
                'age'   => 28,
                'city'  => 'Ahmedabad'
            ],
            [
                'name'  => 'Pooja',
                'email' => 'pooja@gmail.com',
                'age'   => 23,
                'city'  => 'Surat'
            ],
            [
                'name'  => 'Kunal',
                'email' => 'kunal@gmail.com',
                'age'   => 25,
                'city'  => 'Vadodara'
            ],
            [
                'name'  => 'Sakshi',
                'email' => 'sakshi@gmail.com',
                'age'   => 21,
                'city'  => 'Kolhapur'
            ],
            [
                'name'  => 'Deepak',
                'email' => 'deepak@gmail.com',
                'age'   => 29,
                'city'  => 'Udaipur'
            ],
            [
                'name'  => 'Nikita',
                'email' => 'nikita@gmail.com',
                'age'   => 22,
                'city'  => 'Aurangabad'
            ]
        ]);
        $students->each(function($student){
            student::insert($student);
        }
    );
 */
    
        
        
    }
}
