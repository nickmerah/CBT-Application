<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use App\Interfaces\ExamRepositoryInterface;
use App\Interfaces\ClassRepositoryInterface;
use App\Interfaces\StudentRepositoryInterface;
use App\Interfaces\QuestionRepositoryInterface;


class DashBoardService
{
    protected $studentRepository;
    protected $examRepository;
    protected $questionRepository;
    protected $classRepository;

    public function __construct(
        StudentRepositoryInterface $studentRepository,
        ExamRepositoryInterface $examRepository,
        QuestionRepositoryInterface $questionRepository,
        ClassRepositoryInterface $classRepository,
    ) {
        $this->studentRepository  = $studentRepository;
        $this->examRepository     = $examRepository;
        $this->questionRepository = $questionRepository;
        $this->classRepository = $classRepository;
    }

    public function getAdminDashboardStats(): array
    {
        // return Cache::remember('dashboard_admin_stats', now()->addMinutes(5), function () {
        return [
            'students'  => $this->studentRepository->getAll()->count(),
            'exams'     => $this->examRepository->getAll()->count(),
            'questions' => $this->questionRepository->getAll()->count(),
            'classes' => $this->classRepository->getAll()->count(),
        ];
        //   });
    }

    public function getDashboardStats(): array
    {
        $exams = $this->examRepository->getStudentExams();
        $exams = $exams->filter(function ($examStudent) {
            return now()->lt($examStudent->exam->end_date);
        });


        // return Cache::remember('dashboard_stats', now()->addMinutes(5), function () use ($exams) {
        return [
            'currentExam'  => $exams->count(),
            'totalExam'     => $this->examRepository->getStudentExams()->count(),
            'results' => $this->examRepository->getStudentResults()->count(),
        ];
        //  });
    }
}
