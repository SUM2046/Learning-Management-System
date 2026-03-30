<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class UsersExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return User::with(['student', 'teacher'])->get();
    }

    public function headings(): array
    {
        return [
            'Name',
            'Email',
            'Role',
            'Status',
            'Student ID',
            'Batch',
            'Teacher ID',
            'Department',
            'Specialization',
            'Created At',
        ];
    }

    public function map($user): array
    {
        return [
            $user->name,
            $user->email,
            $user->role,
            $user->status,
            $user->student ? $user->student->student_id : '',
            $user->student ? $user->student->batch : '',
            $user->teacher ? $user->teacher->teacher_id : '',
            $user->teacher ? $user->teacher->department : '',
            $user->teacher ? $user->teacher->specialization : '',
            $user->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
