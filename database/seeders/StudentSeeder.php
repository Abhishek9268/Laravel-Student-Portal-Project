<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $students = [
            [
                'student_id' => 'STU-1001',
                'name' => 'Alice Johnson',
                'email' => 'alice.j@example.com',
                'phone' => '9876543210',
                'gender' => 'Female',
                'dob' => '2004-05-12',
                'course' => 'B.Sc. Computer Science',
                'address' => '123 Pine Street, New York, NY',
                'created_at' => now()->subDays(12),
            ],
            [
                'student_id' => 'STU-1002',
                'name' => 'Bob Smith',
                'email' => 'bob.s@example.com',
                'phone' => '8765432109',
                'gender' => 'Male',
                'dob' => '2003-08-22',
                'course' => 'B.Tech Information Technology',
                'address' => '456 Oak Avenue, Boston, MA',
                'created_at' => now()->subDays(10),
            ],
            [
                'student_id' => 'STU-1003',
                'name' => 'Charlie Brown',
                'email' => 'charlie.b@example.com',
                'phone' => '7654321098',
                'gender' => 'Male',
                'dob' => '2004-11-03',
                'course' => 'B.Sc. Computer Science',
                'address' => '789 Maple Drive, Chicago, IL',
                'created_at' => now()->subDays(8),
            ],
            [
                'student_id' => 'STU-1004',
                'name' => 'Diana Prince',
                'email' => 'diana.p@example.com',
                'phone' => '6543210987',
                'gender' => 'Female',
                'dob' => '2003-04-15',
                'course' => 'B.BA Business Analytics',
                'address' => '101 Wonder Way, Los Angeles, CA',
                'created_at' => now()->subDays(6),
            ],
            [
                'student_id' => 'STU-1005',
                'name' => 'Ethan Hunt',
                'email' => 'ethan.h@example.com',
                'phone' => '5432109876',
                'gender' => 'Male',
                'dob' => '2002-09-09',
                'course' => 'B.Tech Information Technology',
                'address' => '222 Mission Lane, San Francisco, CA',
                'created_at' => now()->subDays(5),
            ],
            [
                'student_id' => 'STU-1006',
                'name' => 'Fiona Gallagher',
                'email' => 'fiona.g@example.com',
                'phone' => '4321098765',
                'gender' => 'Female',
                'dob' => '2003-12-25',
                'course' => 'B.BA Business Analytics',
                'address' => '333 South Side St, Chicago, IL',
                'created_at' => now()->subDays(4),
            ],
            [
                'student_id' => 'STU-1007',
                'name' => 'George Clark',
                'email' => 'george.c@example.com',
                'phone' => '3210987654',
                'gender' => 'Male',
                'dob' => '2004-02-18',
                'course' => 'B.Sc. Data Science',
                'address' => '444 Kings Road, Seattle, WA',
                'created_at' => now()->subDays(3),
            ],
            [
                'student_id' => 'STU-1008',
                'name' => 'Hannah Baker',
                'email' => 'hannah.b@example.com',
                'phone' => '2109876543',
                'gender' => 'Female',
                'dob' => '2005-01-30',
                'course' => 'B.Sc. Data Science',
                'address' => '555 Liberty Blvd, Crestmont, CA',
                'created_at' => now()->subDays(2),
            ],
            [
                'student_id' => 'STU-1009',
                'name' => 'Ian Malcolm',
                'email' => 'ian.m@example.com',
                'phone' => '1098765432',
                'gender' => 'Male',
                'dob' => '2001-07-11',
                'course' => 'B.Sc. Mathematics',
                'address' => '666 Chaos Theory Ave, Austin, TX',
                'created_at' => now()->subDays(1),
            ],
            [
                'student_id' => 'STU-1010',
                'name' => 'Julia Roberts',
                'email' => 'julia.r@example.com',
                'phone' => '9988776655',
                'gender' => 'Female',
                'dob' => '2003-10-28',
                'course' => 'B.A. English Literature',
                'address' => '777 Hollywood Blvd, Los Angeles, CA',
                'created_at' => now(),
            ],
            [
                'student_id' => 'STU-1011',
                'name' => 'Kevin Hart',
                'email' => 'kevin.h@example.com',
                'phone' => '8877665544',
                'gender' => 'Male',
                'dob' => '2004-07-06',
                'course' => 'B.A. English Literature',
                'address' => '888 Comedy Club Way, Philadelphia, PA',
                'created_at' => now(),
            ],
            [
                'student_id' => 'STU-1012',
                'name' => 'Laura Croft',
                'email' => 'laura.c@example.com',
                'phone' => '7766554433',
                'gender' => 'Female',
                'dob' => '2002-02-14',
                'course' => 'B.Sc. Archaeology',
                'address' => '999 Croft Manor, Surrey, UK',
                'created_at' => now(),
            ],
        ];

        foreach ($students as $student) {
            \App\Models\Student::create($student);
        }
    }
}
