<?php

namespace App\Interfaces;

interface StudentRepositoryInterface
{
    public function getAll();
    public function store(array $data);
    public function find($id);
    public function update($id, array $data);
    public function delete($id);
    public function getStudentsByClass(int $classId);
    public function assignStudentstoExam(array $data);
}
