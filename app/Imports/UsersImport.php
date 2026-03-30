<?php

namespace App\Imports;

use App\Models\User;
use App\Models\Student;
use App\Models\Teacher;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UsersImport implements ToModel, WithHeadingRow, WithValidation
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return DB::transaction(function () use ($row) {
            $user = User::create([
                'name' => $row['name'],
                'email' => $row['email'],
                'password' => Hash::make($row['password'] ?? 'password123'),
                'role' => $row['role'],
                'status' => $row['status'] ?? 'active',
            ]);

            if ($row['role'] === 'student') {
                Student::create([
                    'user_id' => $user->id,
                    'student_id' => $row['student_id'] ?? 'STU' . str_pad($user->id, 4, '0', STR_PAD_LEFT),
                    'batch' => $row['batch'] ?? null,
                    'enrollment_date' => now(),
                ]);
            } elseif ($row['role'] === 'teacher') {
                Teacher::create([
                    'user_id' => $user->id,
                    'teacher_id' => $row['teacher_id'] ?? 'TCH' . str_pad($user->id, 4, '0', STR_PAD_LEFT),
                    'department' => $row['department'] ?? null,
                    'specialization' => $row['specialization'] ?? null,
                    'hire_date' => now(),
                ]);
            }

            return $user;
        });
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:admin,teacher,student',
            'status' => 'nullable|in:active,suspended,inactive',
            'student_id' => 'nullable|string|unique:students,student_id',
            'teacher_id' => 'nullable|string|unique:teachers,teacher_id',
            'batch' => 'nullable|string|max:255',
            'department' => 'nullable|string|max:255',
            'specialization' => 'nullable|string|max:255',
        ];
    }
}
