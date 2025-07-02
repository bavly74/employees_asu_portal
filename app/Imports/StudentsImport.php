<?php

namespace App\Imports;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use App\User ;
use App\Student;
class StudentsImport implements ToCollection
{
    /**
    * @param Collection $collection
    */
    public function collection(Collection $rows)
    {
        unset($rows[0]); 

        foreach ($rows as $index => $row) {
            try {
                DB::transaction(function () use ($row) {
                    $user = User::create([
                        'name' => $row[0],
                        'email' => $row[1],
                        'role' => 2,
                        'password' => Hash::make($row[2]),
                    ]);

                    Student::create([
                        'user_id' => $user->id,
                        'graduation_year' => $row[3],
                        'national_id' => $row[4],
                        'field' => $row[5],
                        'grade' => $row[6],
                        'faculty_id' => $row[7],
                        'approved' => 1,
                    ]);
                });
            } catch (\Exception $e) {
                throw new \Exception("حدث خطأ في الصف رقم " . ($index + 1) . ": " . $e->getMessage());
            }
        }
    }
}
