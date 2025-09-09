<?php

namespace App\Repositories;

use App\Models\Support\Option;
use App\Models\Support\Subject;
use App\Imports\QuestionsImport;
use App\Models\Support\Question;
use Maatwebsite\Excel\Facades\Excel;
use App\Interfaces\QuestionRepositoryInterface;

class QuestionRepository implements QuestionRepositoryInterface
{
    public function getAll()
    {
        return Question::whereHas('subject', function ($q) {
            $q->where('school_id', auth('admin')->user()->school_id);
        })->orderBy('qid', 'desc')->get();
    }

    public function store(array $data)
    {

        return Question::create($data);
    }

    public function find(int $id)
    {
        return Question::findOrFail($id);
    }

    public function update($id, array $data)
    {
        $question = $this->find($id);
        $question->update($data);
        return $question;
    }

    public function delete(int $id)
    {
        $question = $this->find($id);
        return $question->delete();
    }

    public function createQuestion(array $data): Question
    {
        return Question::create($data);
    }

    public function createOption(array $data): Option
    {
        return Option::create($data);
    }

    public function findWithOptions(int $id)
    {
        return Question::with('options')->findOrFail($id);
    }

    public function findById(int $id)
    {
        return Question::with('options')->find($id);
    }

    public function findWithSubject()
    {
        return Subject::withCount([
            'questions' => function ($q) {
                $q->where('school_id', auth('admin')->user()->school_id);
            }
        ])
            ->whereHas('questions', function ($q) {
                $q->where('school_id', auth('admin')->user()->school_id);
            })
            ->orderBy('cid', 'desc')
            ->get();
    }

    public function deleteSubjectQuestions(int $id)
    {
        return Question::where('cid', $id)->delete();
    }

    public function importQuestions($file, $cid)
    {
        Excel::import(new QuestionsImport($cid), $file);
    }
}
