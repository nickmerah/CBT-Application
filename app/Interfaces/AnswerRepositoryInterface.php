<?php

namespace App\Interfaces;

interface AnswerRepositoryInterface
{
    public function getSavedAnswers(int $rid);
    public function updateAnswerScore(int $rid, int $qid, int $score);
    public function getTotalScore(int $rid, int $uid);
}
