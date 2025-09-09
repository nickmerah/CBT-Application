<?php

namespace App\Repositories;

use App\Models\Support\Classes;
use App\Interfaces\ClassRepositoryInterface;

class ClassRepository implements ClassRepositoryInterface
{
    public function getAll()
    {
        $classes = [];

        Classes::where('school_id', auth('admin')->user()->school_id)
            ->chunk(100, function ($rows) use (&$classes) {
                foreach ($rows as $row) {
                    $classes[] = $row;
                }
            });

        return collect($classes);
    }

    public function store(array $data)
    {

        return Classes::create($data);
    }

    public function find($id)
    {
        return Classes::where('school_id', auth('admin')->user()->school_id)->findOrFail($id);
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
}
