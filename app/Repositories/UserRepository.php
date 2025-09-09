<?php

namespace App\Repositories;

use App\Interfaces\UserRepositoryInterface;
use App\Models\Support\AdminUser;

class UserRepository implements UserRepositoryInterface
{
    public function getAll()
    {
        $users = [];

        AdminUser::where('school_id', auth('admin')->user()->school_id)
            ->chunk(100, function ($rows) use (&$users) {
                foreach ($rows as $row) {
                    $users[] = $row;
                }
            });

        return collect($users);
    }

    public function store(array $data)
    {

        return AdminUser::create($data);
    }

    public function find($id)
    {
        return AdminUser::where('school_id', auth('admin')->user()->school_id)->findOrFail($id);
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
