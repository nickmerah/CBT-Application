<?php

namespace App\Interfaces;

interface ExamRepositoryInterface
{
    public function getAll();
    public function store(array $data);
    public function find(int $id);
    public function update(int $id, array $data);
    public function delete(int $id);
    public function createExam(array $data);
    public function findWithSubjects(int $id);
    public function updateExam($id, array $data);
    public function saveExamStudents(array $data);
    public function getExamStudents();
    public function getStudentsExam(int $id);
    public function deleteStudentsExam(int $id, array $studentId);
    public function fetchResults(array $filters);
    public function deleteExamResult(int $rid);
    public function getExamResultDetails(int $rid);
    public function getExamQuestions(string $qid);
    public function getExamOptions(string $qid);
    public function getQuizByResultId(array $rid);
    public function updateResult(int $rid, array $data);
    public function getStudentExams();
    public function findResultByExam(int $examId);
    public function createExamResult(array $data);
    public function findResultById(int $resultId);
    public function getAnswersByResultId(int $resultId);
    public function getQuestions(string $qid);
    public function getOptions(string $qid);
    public function findResultWithExam(string $resultId);
    public function updateExamResult($exam, array $data);
    public function saveAnswer(int $rid, int $uid, array $data);
    public function updateIndividualTime(int $rid, string $individualTime);
    public function findQuestion(int $qid);
    public function incrementCorrected(int $qid);
    public function incrementIncorrected(int $qid);
    public function getStudentResults();
    public function updateQuestionPerformance(int $qid, int $status);
}
