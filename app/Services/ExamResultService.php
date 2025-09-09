<?php

namespace App\Services;

use Illuminate\Http\RedirectResponse;
use App\Interfaces\ExamRepositoryInterface;
use App\Interfaces\AnswerRepositoryInterface;

class ExamResultService
{
    protected $examRepository;
    protected $answerRepository;

    public function __construct(ExamRepositoryInterface $examRepository, AnswerRepositoryInterface $answerRepository)
    {
        $this->examRepository = $examRepository;
        $this->answerRepository = $answerRepository;
    }

    public function getExamResultDetails($resultId): array
    {
        $results = $this->examRepository->getExamResultDetails($resultId);
        $result  = $results->first();

        if (is_null($result)) {
            return [];
        }

        $rQids           = (string)($result['r_qids'] ?? '');
        $scoreIndividual = (string)($result['score_individual'] ?? '');
        $individualTime  = (string)($result['individual_time'] ?? '');

        $questionsRaw   = $this->examRepository->getExamQuestions($rQids);
        $optionsRaw     = $this->examRepository->getExamOptions($rQids);
        $savedAnswers   = $this->answerRepository->getSavedAnswers($result->rid);

        // Pre-split once
        $scoreFlags = $this->explodeCsv($scoreIndividual);

        $questions = [];
        $hasPendingLongAnswer = false;

        foreach ($questionsRaw as $idx => $q) {
            $qid       = $q['qid'];
            $qType     = (string)$q['question_type'];
            $flag      = $scoreFlags[$idx] ?? null; // '1','2','0','3'
            $statusTxt = $this->mapScoreStatus($flag);

            // Options & saved answers scoped to this qid
            $opts = collect($optionsRaw)->where('qid', $qid)->values();
            $savedForQ = collect($savedAnswers)->where('qid', $qid)->values();

            // Build user and correct answers by type
            [$userAns, $extra] = $this->extractUserAnswers($qType, $savedForQ, $opts);
            $correctAns = $this->extractCorrectAnswers($qType, $opts);

            // Styling (kept inline to preserve design)
            [$bg, $fg] = $this->colorsForFlag($flag);

            // Marking controls for long answer pending
            $showMarking = ($qType === 'Long Answer'
                && ($result['result_status'] ?? '') === 'Pending'
                && (string)$flag === '3');
            if ($showMarking) {
                $hasPendingLongAnswer = true;
            }

            $questions[] = [
                'index'           => $idx + 1,
                'qid'             => $qid,
                'question'        => (string)$q['question'],   // HTML
                'type'            => $qType,
                'scoreFlag'       => (string)$flag,
                'statusText'      => $statusTxt,
                'bg'              => $bg,
                'fg'              => $fg,
                'userAnswers'     => $userAns,                 // varies by type
                'correctAnswers'  => $correctAns,              // varies by type
                'userWordCount'   => is_string($userAns) ? str_word_count(strip_tags($userAns)) : null,
                // extras for matching
                'userMatchMap'    => $extra['userMatchMap'] ?? [],   // [left=>right]
                'userMatchRight'  => $extra['userMatchRight'] ?? [], // aligned with col1
                // controls
                'showMarking'     => $showMarking,
            ];
        }

        return [
            'results'               => $result,
            'questions'             => $questions,
            'qtime'                 => $this->buildQtime($scoreIndividual, $individualTime),
            'hasPendingLongAnswer'  => $hasPendingLongAnswer,
        ];
    }

    private function explodeCsv(?string $csv): array
    {
        $csv = (string)$csv;
        if ($csv === '') return [];
        return array_map('trim', explode(',', $csv));
    }


    private function mapScoreStatus($flag): string
    {
        return match ((string)$flag) {
            '1' => 'Correct',
            '2' => 'Wrong',
            '0' => 'Unattempted',
            '3' => 'Marking Pending',
            default => 'Unknown',
        };
    }


    private function extractUserAnswers(string $type, $savedForQ, $opts): array
    {
        $extra = [];

        if ($type === 'Multiple Choice Single Answer' || $type === 'Multiple Choice Multiple Answer') {
            $saved = collect($savedForQ)->pluck('q_option')->filter(fn($v) => $v !== null && $v !== '')->values();

            $savedOidStrings = $saved->map(fn($v) => (string)$v)->all();
            $fromOids = collect($opts)
                ->filter(fn($o) => in_array((string)($o['oid'] ?? ''), $savedOidStrings, true))
                ->pluck('q_option')
                ->values()
                ->all();

            if (!empty($fromOids)) {
                return [$fromOids, $extra];
            }

            return [$saved->all(), $extra];
        }

        if ($type === 'Short Answer' || $type === 'Long Answer') {
            $ans = (string) (collect($savedForQ)->first()['q_option'] ?? '');
            return [$ans, $extra];
        }

        if ($type === 'Match the Column') {

            $pairs = collect($savedForQ)->pluck('q_option')->all();
            $map = [];
            foreach ($pairs as $p) {
                if (strpos($p, '___') !== false) {
                    [$l, $r] = explode('___', $p, 2);
                    $map[(string)$l] = (string)$r;
                }
            }

            $col1 = collect($opts)->pluck('q_option')->values()->all();
            $userRight = [];
            foreach ($col1 as $l) {
                $userRight[] = $map[$l] ?? '';
            }
            $extra['userMatchMap']   = $map;
            $extra['userMatchRight'] = $userRight;
            return [$pairs, $extra];
        }

        return [[], $extra];
    }


    private function extractCorrectAnswers(string $type, $opts)
    {
        if ($type === 'Multiple Choice Single Answer' || $type === 'Multiple Choice Multiple Answer') {
            return $opts->filter(fn($o) => ($o['score'] ?? 0) >= 0.1)->pluck('q_option')->values()->all();
        }

        if ($type === 'Short Answer') {
            return $opts->pluck('q_option')->values()->all();
        }

        if ($type === 'Match the Column') {
            return [
                'col1' => $opts->pluck('q_option')->values()->all(),
                'col2' => $opts->pluck('q_option_match')->values()->all(),
            ];
        }

        if ($type === 'Long Answer') {
            return [];
        }

        return [];
    }


    private function colorsForFlag($flag): array
    {
        return match ((string)$flag) {
            '1' => ['#71ba5d', '#ffffff'],   // correct => green bg, white text
            '2' => ['#ff5e5e', '#ffffff'],   // wrong   => red bg, white text
            '3' => ['#fdfbcf', '#000000'],   // pending => pale yellow
            default => ['#ffffff', '#000000'],
        };
    }

    /**
     * Build chart data for question times.
     */
    private function buildQtime(string $scoreIndividual, string $individualTime): string
    {
        $flags = $this->explodeCsv($scoreIndividual);
        $times = $this->explodeCsv($individualTime);

        $qtime = [["Question No.", "Time in Seconds"]];
        foreach ($times as $i => $raw) {
            $val = ($raw === '0' || $raw === '') ? 1 : (int)$raw;
            $flag = $flags[$i] ?? null;

            $label = match ((string)$flag) {
                '1' => 'Correct Score',
                '2' => 'Wrong Score',
                '0' => 'Unattempted',
                '3' => 'Marking Pending',
                default => 'Unknown',
            };

            $qtime[] = ['Q ' . ($i + 1) . ") - \"{$label}\" ", $val];
        }

        return json_encode($qtime);
    }

    public function assignExamScore(array $drid, array $dqid, array $dscore): void
    {
        $nos = count($dqid);

        for ($i = 0; $i < $nos; $i++) {
            $rid   = $drid[$i];
            $qid   = $dqid[$i];
            $score = $dscore[$i];

            $quiz = $this->examRepository->getQuizByResultId($rid);

            $score_obtained       = $quiz->score_obtained + $score;
            $correct_score        = $quiz->correct_score;
            $percentage_obtained  = ($score_obtained / ($quiz->noq * $correct_score)) * 100;
            $result_status        = $percentage_obtained >= $quiz->pass_percentage ? 'Pass' : 'Fail';

            $this->examRepository->updateResult($rid, [
                'score_obtained'      => $score_obtained,
                'percentage_obtained' => $percentage_obtained,
                'result_status'       => $result_status,
            ]);

            $this->answerRepository->updateAnswerScore($rid, $qid, $score);
        }
    }

    public function startExam($examId)
    {
        $exam = $this->examRepository->find($examId);

        if (is_null($exam)) {
            return redirect()->route('exam')->with('error', 'Invalid Exam or Exam does not exist.');
        }

        $startTime = $exam->getRawOriginal('start_date');
        $endTime   = $exam->getRawOriginal('end_date');

        // exam not yet started
        if ($startTime > time()) {
            return redirect()->route('viewexam', ['examId' => $examId])
                ->with('error', 'Exam Time has not Started.');
        }

        // exam ended
        if ($endTime < time()) {
            return redirect()->route('viewexam', ['examId' => $examId])
                ->with('error', 'Exam Time has Ended.');
        }

        // check if result already exists
        $examResult   = $this->examRepository->findResultByExam($examId);
        $resultStatus = $examResult->first()->result_status ?? 'NotStarted';
        $resultId     = $examResult->first()->rid ?? 0;

        if ($resultStatus !== 'Open' && $resultStatus !== 'NotStarted') {
            return redirect()->route('viewexam', ['examId' => $examId])
                ->with('error', 'Exam Already Taken.');
        }

        // exam already started
        if ($resultStatus === 'Open') {
            return redirect()->route('attemptexam', ['resultId' => $resultId]);
        }

        $resultId = $this->buildExamResult($examId);

        return redirect()->route('attemptexam', ['resultId' => $resultId]);
    }

    protected function buildExamResult($examId)
    {
        $exam = $this->examRepository->findWithSubjects($examId);

        $qids = [];
        $categories = [];
        $category_range = [];

        foreach ($exam->subjects as $subject) {
            $noq = $subject->pivot->no_of_questions;

            $questions = $subject->questions()
                ->inRandomOrder()
                ->limit($noq)
                ->get();

            foreach ($questions as $i => $question) {
                $qids[] = $question->qid;

                if (!in_array($subject->category_name, $categories)) {
                    $categories[] = $subject->category_name;
                    $category_range[] = $i + $noq;
                }
            }
        }

        $zeros = array_fill(0, count($qids), 0);

        return $this->examRepository->createExamResult([
            'quid'             => $examId,
            'uid'              => auth('web')->id(),
            'r_qids'           => implode(',', $qids),
            'categories'       => implode(',', $categories),
            'category_range'   => implode(',', $category_range),
            'start_time'       => time(),
            'end_time'       => 0,
            'individual_time'  => implode(',', $zeros),
            'score_individual' => implode(',', $zeros),
            'attempted_ip'     => request()->ip(),
            'result_status'    => 'Open',
        ]);
    }

    public function handleAttemptExam($resultId)
    {
        $result = $this->examRepository->findResultById($resultId);

        $resultStatus = $result->result_status ?? '';

        // Already submitted
        if ($resultStatus !== 'Open') {
            return [
                'error' => 'Exam Already Taken.',
                'redirect' => 'exam'
            ];
        }

        $endDate   = $result->exam->getRawOriginal('end_date');
        $duration  = $result->exam->duration;
        $startTime = $result->start_time;

        // expired by end_date
        if ($endDate < time()) {
            $this->submitExamResult($resultId);
            return [
                'error' => 'Exam Time has Ended.',
                'redirect' => 'exam'
            ];
        }

        // expired by duration
        if (($startTime + ($duration * 60)) < time()) {
            $this->submitExamResult($resultId);
            return [
                'error' => 'Exam Time is Over.',
                'redirect' => 'exam'
            ];
        }

        // still valid → return exam data for the view
        return [
            'view' => 'student.attemptexam',
            'data' => [
                'test'          => $result->toArray(),
                'saved_answers' => $this->answerRepository->getSavedAnswers($resultId),
                'seconds'       => ($duration * 60) - (time() - $startTime),
                'questions'     => $this->examRepository->getQuestions($result->r_qids),
                'options'       => $this->examRepository->getOptions($result->r_qids),
                'title'         => $result->exam->quiz_name,
            ]
        ];
    }

    public function submitExamResult($resultId)
    {
        $quiz = $this->examRepository->findResultWithExam($resultId);

        $correctScore = $quiz->exam->correct_score;
        $scoreIndividual = explode(',', $quiz->score_individual);
        $r_qids = explode(',', $quiz->r_qids);
        $qidsPerf = array();
        $marks = 0;
        $totalTime    = array_sum(explode(',', $quiz->individual_time));
        $manualValuation = 0;

        foreach ($scoreIndividual as $mk => $rawScore) {
            $score = (int) $rawScore;
            $qidsPerf[$r_qids[$mk]] = $score;

            if (in_array($score, [1, 2], true)) {
                $marks += $correctScore;
            } elseif ($score === 3) {
                $manualValuation = 1;
            }
        }

        // marks from answers
        $marks = $this->answerRepository->getTotalScore($resultId, $quiz->uid);

        // calculate percentage
        $percentageObtained = (int)(($marks / ($quiz->exam->noq * $correctScore)) * 100);

        // Pass/Fail
        $qr = $percentageObtained >= $quiz->exam->pass_percentage ? 'Pass' : 'Fail';

        // update result
        $this->examRepository->updateExamResult($quiz, [
            'total_time' => $totalTime,
            'end_time'   => time(),
            'score_obtained' => $marks,
            'percentage_obtained' => $percentageObtained,
            'manual_valuation' => $manualValuation,
            'result_status' => $manualValuation ? 'Pending' : $qr,
        ]);

        foreach ($qidsPerf as $qid => $status) {
            $this->examRepository->updateQuestionPerformance($qid, $status);
        }

        return true;
    }

    public function saveAnswer(array $data)
    {
        $rid = $data['rid'] ?? null;
        $uid = auth('web')->id();

        if (!$rid || !$uid) {
            throw new \Exception("Invalid request. Missing RID or UID.");
        }

        return $this->examRepository->saveAnswer($rid, $uid, $data);
    }

    public function setIndividualTime($rid, $individualTime)
    {
        return $this->examRepository->updateIndividualTime($rid, $individualTime);
    }

    public function assignScore(int $rid, int $qno, int $score): bool
    {
        $quiz = $this->examRepository->findResultWithExam($rid);

        $scoreInd = explode(',', $quiz->score_individual);
        $scoreInd[$qno] = $score; // update score for this question

        $rQids = explode(',', $quiz->r_qids);
        $correctScore = $quiz->exam->correct_score;
        $incorrectScore = $quiz->exam->incorrect_score;

        $marks = 0;
        $manualValuation = 0;

        foreach ($scoreInd as $sc) {
            if ($sc == 1) {
                $marks += $correctScore;
            } elseif ($sc == 2) {
                $marks += $incorrectScore;
            } elseif ($sc == 3) {
                $manualValuation = 1;
            }
        }

        $percentageObtained = ($quiz->exam->noq > 0)
            ? ($marks / $quiz->exam->noq) * 100
            : 0;

        $qr = $percentageObtained >= $quiz->exam->pass_percentage ? 'Pass' : 'Fail';

        $userdata = [
            'score_individual' => implode(',', $scoreInd),
            'score_obtained' => $marks,
            'percentage_obtained' => $percentageObtained,
            'manual_valuation' => $manualValuation,
            'result_status' => $manualValuation == 1 ? 'Pending' : $qr,
        ];

        // update result row
        $this->examRepository->updateResult($rid, $userdata);

        // update answer
        $this->answerRepository->updateAnswerScore($rid, $qno, $score);

        // update question performance
        $qp = $rQids[$qno] ?? null;
        if ($qp) {
            if ($score == 1) {
                $this->examRepository->incrementCorrected($qp);
            } elseif ($score == 2) {
                $this->examRepository->incrementIncorrected($qp);
            }
        }

        return true;
    }

    public function validateResultAccess($result): ?string
    {
        if (! $result) {
            return 'Result not found.';
        }

        if ($result['result_status'] === 'Open') {
            return 'You can only view your result after submitting the examination.';
        }

        if (optional($result['student'])->uid !== auth('web')->id()) {
            return 'You can only view your own result.';
        }

        return null;
    }
}
