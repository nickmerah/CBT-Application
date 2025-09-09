<?php

namespace App\Repositories;

use App\Models\Support\Answer;
use App\Interfaces\AnswerRepositoryInterface;

class AnswerRepository implements AnswerRepositoryInterface
{
    public function getSavedAnswers($id)
    {
        return Answer::getSavedAnswers($id);
    }

    public function updateAnswerScore($rid, $qid, $score)
    {
        return Answer::where('rid', $rid)
            ->where('qid', $qid)
            ->update(['score_u' => $score]);
    }


    public function getTotalScore($rid, $uid)
    {
        return Answer::where('rid', $rid)
            ->where('uid', $uid)
            ->sum('score_u');
    }
}
