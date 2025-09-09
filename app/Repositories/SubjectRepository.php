<?php

namespace App\Repositories;

use App\Models\Support\Subject;
use App\Interfaces\SubjectRepositoryInterface;

class SubjectRepository implements SubjectRepositoryInterface
{
    public function getAll()
    {
        $subjects = [];

        Subject::where('school_id', auth('admin')->user()->school_id)
            ->chunk(100, function ($rows) use (&$subjects) {
                foreach ($rows as $row) {
                    $subjects[] = $row;
                }
            });

        return collect($subjects);
    }

    public function store(array $data)
    {

        return Subject::create($data);
    }

    public function find($id)
    {
        return Subject::where('school_id', auth('admin')->user()->school_id)->findOrFail($id);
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

    public function getSubjectWithCount($id)
    {
        return Subject::withCount('questions')->find($id);
    }
}
