<?php

namespace App\Interfaces;

use App\Models\Support\Option;
use App\Models\Support\Question;

interface QuestionRepositoryInterface
{
    public function getAll();
    public function store(array $data);
    public function find(int $id);
    public function update(int $id, array $data);
    public function delete(int $id);
    public function createQuestion(array $data): Question;
    public function createOption(array $data): Option;
    public function findWithOptions(int $id);
    public function findById(int $id);
    public function findWithSubject();
    public function deleteSubjectQuestions(int $id);
    public function importQuestions($file, $cid);
}
