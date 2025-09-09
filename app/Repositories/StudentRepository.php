<?php

namespace App\Repositories;

use App\Interfaces\StudentRepositoryInterface;
use App\Models\Support\ExamStudent;
use App\Models\Support\Student;

class StudentRepository implements StudentRepositoryInterface
{
    public function getAll()
    {
        $users = [];

        Student::where('school_id', auth('admin')->user()->school_id)
            ->chunk(100, function ($rows) use (&$users) {
                foreach ($rows as $row) {
                    $users[] = $row;
                }
            });

        return collect($users);
    }

    public function store(array $data)
    {

        return Student::create($data);
    }

    public function find($id)
    {
        return Student::where('school_id', auth('admin')->user()->school_id)->findOrFail($id);
    }

    public function update($id, array $data)
    {
        $subject = $this->find($id);
        $subject->update($data);
        return $subject;
    }

    public function delete($id)
    {
        $subject = $this->find($id);
        return $subject->delete();
    }

    public function getStudentsByClass($classId)
    {
        return Student::where('dept', $classId)
            ->select('uid', 'registration_no', 'first_name', 'last_name', 'other_name')
            ->orderBy('registration_no')
            ->get();
    }

    public function assignStudentstoExam($data)
    {

        $records = collect($data['studentlist'])->map(function ($studentId) use ($data) {
            return [
                'studentId'  => $studentId,
                'quid'       => $data['examId'],
                'datetime' => now(),
            ];
        })->toArray();

        ExamStudent::upsert(
            $records,
            ['studentId', 'quid'],
            ['datetime']
        );

        return;
    }
}
