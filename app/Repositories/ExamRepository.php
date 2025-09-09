<?php

namespace App\Repositories;

use Carbon\Carbon;
use App\Models\Support\Exam;
use App\Models\Support\Answer;
use App\Models\Support\Option;
use App\Models\Support\Student;
use App\Models\Support\Question;
use App\Models\Support\ExamResult;
use Illuminate\Support\Facades\DB;
use App\Models\Support\ExamStudent;
use App\Interfaces\ExamRepositoryInterface;

class ExamRepository implements ExamRepositoryInterface
{
    public function getAll()
    {
        $exams = [];

        Exam::where('school_id', auth('admin')->user()->school_id)
            ->chunk(100, function ($rows) use (&$exams) {
                foreach ($rows as $row) {
                    $exams[] = $row;
                }
            });

        return collect($exams);
    }

    public function store(array $data)
    {

        return Exam::create($data);
    }

    public function find(int $id)
    {
        return Exam::findOrFail($id);
    }

    public function update($id, array $data)
    {
        $question = $this->find($id);
        $question->update($data);
        return $question;
    }

    public function delete(int $id)
    {
        $exams = $this->find($id);
        return $exams->delete();
    }

    public function findWithSubjects($id)
    {
        return Exam::with('subjects')->findOrFail($id);
    }

    public function createExam(array $data)
    {
        DB::beginTransaction();

        try {
            $subjects = $data['subjects'] ?? [];
            $noOfQuestions = $data['no_of_questions'] ?? [];

            $examData = [
                'quiz_name'        => $data['quiz_name'],
                'description'      => $data['description'] ?? null,
                'start_date'       => Carbon::parse($data['start_date'])->timestamp,
                'end_date'         => Carbon::parse($data['end_date'])->timestamp,
                'duration'         => $data['duration'],
                'pass_percentage'  => $data['pass_percentage'],
                'correct_score'    => $data['correct_score'],
                'incorrect_score'  => $data['incorrect_score'],
                'view_answer'      => $data['view_answer'],
                'maximum_attempts' => $data['maximum_attempts'] ?? 1,
                'question_selection' => 0,
                'noq'              => 0,
                'qids'             => '',
                'school_id'        => auth('admin')->user()->school_id,
            ];

            $exam = Exam::create($examData);

            $allQuestionIds = [];
            $totalQuestions = 0;

            foreach ($subjects as $subjectId) {
                $limit = $noOfQuestions[$subjectId] ?? 0;

                if ($limit > 0) {
                    $questions = Question::where('cid', $subjectId)
                        ->inRandomOrder()
                        ->limit($limit)
                        ->pluck('qid')
                        ->toArray();

                    $exam->subjects()->attach($subjectId, [
                        'no_of_questions' => count($questions),
                        'qids' => implode(',', $questions),
                    ]);

                    $allQuestionIds = array_merge($allQuestionIds, $questions);
                    $totalQuestions += count($questions);
                }
            }

            $exam->update([
                'noq'  => $totalQuestions,
                'qids' => implode(',', $allQuestionIds),
            ]);

            DB::commit();
            return $exam;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function updateExam($id, array $data)
    {
        DB::beginTransaction();

        try {
            $exam = Exam::findOrFail($id);

            $subjects = $data['subjects'] ?? [];
            $noOfQuestions = $data['no_of_questions'] ?? [];

            $allQuestionIds = [];
            $totalQuestions = 0;

            $exam->subjects()->detach();

            foreach ($subjects as $subjectId) {
                $limit = $noOfQuestions[$subjectId] ?? 0;

                if ($limit > 0) {
                    $questions = Question::where('cid', $subjectId)
                        ->inRandomOrder()
                        ->limit($limit)
                        ->pluck('qid')
                        ->toArray();

                    $exam->subjects()->attach($subjectId, [
                        'no_of_questions' => count($questions),
                        'qids' => implode(',', $questions),
                    ]);

                    $allQuestionIds = array_merge($allQuestionIds, $questions);
                    $totalQuestions += count($questions);
                }
            }

            $exam->update([
                'quiz_name'       => $data['quiz_name'],
                'description'     => $data['description'] ?? null,
                'start_date'      => Carbon::parse($data['start_date'])->timestamp,
                'end_date'        => Carbon::parse($data['end_date'])->timestamp,
                'duration'        => $data['duration'],
                'pass_percentage' => $data['pass_percentage'],
                'correct_score'   => $data['correct_score'],
                'incorrect_score' => $data['incorrect_score'],
                'view_answer'     => $data['view_answer'],
                'noq'             => $totalQuestions,
                'qids'            => implode(',', $allQuestionIds),
            ]);

            DB::commit();
            return $exam;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }


    public function saveExamStudents(array $data)
    {
        DB::beginTransaction();

        try {

            $students = Student::select('uid')
                ->where('dept', $data['classes'])
                ->where('school_id', auth('admin')->user()->school_id)
                ->pluck('uid')
                ->toArray();

            if (empty($students)) {
                DB::commit();
                return [];
            }

            $existing = ExamStudent::where('quid', $data['quiz'])
                ->pluck('studentId')
                ->toArray();

            $studentlist = collect($students)
                ->reject(fn($uid) => in_array($uid, $existing))
                ->map(fn($uid) => [
                    'quid'       => $data['quiz'],
                    'studentId' => $uid,
                ])
                ->values()
                ->all();

            if (!empty($studentlist)) {
                ExamStudent::insert($studentlist);
            }

            DB::commit();

            return array_column($studentlist, 'studentId');
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function getExamStudents()
    {
        $exams = collect();

        Exam::where('school_id', auth('admin')->user()->school_id)
            ->withCount('examStudents')
            ->chunk(100, function ($rows) use (&$exams) {
                $exams = $exams->merge($rows);
            });

        return $exams;
    }

    public function getStudentsExam($examId)
    {
        $examstudentlist = [];

        ExamStudent::with(['exam', 'student'])->where('quid', $examId)
            ->chunk(100, function ($rows) use (&$examstudentlist) {
                foreach ($rows as $row) {
                    $examstudentlist[] = $row;
                }
            });

        return collect($examstudentlist);
    }

    public function deleteStudentsExam($examId, $studentId)
    {
        $ids = $studentId['students'] ?? [];

        if (empty($ids)) {
            return 0;
        }

        $query = ExamStudent::whereIn('studentId', $ids);

        $query->where('quid', $examId);

        return $query->delete();
    }

    public function fetchResults(array $filters = [])
    {
        if (empty($filters['exam']) && empty($filters['start_date']) && empty($filters['class'])) {
            return collect();
        }

        $query = ExamResult::with(['student', 'exam']);

        if (!empty($filters['exam'])) {
            $query->where('quid', $filters['exam']);
        }

        if (!empty($filters['start_date']) && !empty($filters['end_date'])) {
            $query->whereBetween('created_at', [
                $filters['start_date'] . ' 00:00:00',
                $filters['end_date'] . ' 23:59:59'
            ]);
        }

        if (!empty($filters['class'])) {
            $query->whereHas('student', function ($q) use ($filters) {
                $q->where('dept', $filters['class']);
            });
        }

        return $query->get()->map(function ($result) {
            $last_name = $result?->student->last_name ?? 'N/A';
            $first_name = $result?->student->first_name ?? '';
            $other_name = $result?->student->other_name ?? '';
            $qCount = $result->r_qids ? count(array_filter(explode(',', trim($result->r_qids)), 'strlen')) : 0;

            $fullnames = "$last_name $first_name $other_name";
            return [
                'regno'      => $result?->student->registration_no ?? 'N/A',
                'fullname'   => $fullnames,
                'score'      => $result->score_obtained . '/' . $qCount,
                'percentage' => round($result->percentage_obtained) . '%',
                'status'     => $result->result_status,
                'action'     => view('support.examresultdetail', compact('result'))->render(),
            ];
        });
    }

    public function deleteExamResult($rid)
    {
        $query = ExamResult::where('rid', $rid);

        return $query->delete();
    }

    public function getExamResultDetails($resultId)
    {
        ExamResult::with(['exam', 'student'])->where('rid', $resultId)
            ->chunk(100, function ($rows) use (&$examresultlist) {
                foreach ($rows as $row) {
                    $examresultlist[] = $row;
                }
            });

        return collect($examresultlist);
    }

    public function getExamQuestions($qid)
    {
        return Question::getExamQuestions($qid);
    }

    public function getExamOptions($qid)
    {
        return Option::getExamOptions($qid);
    }

    public function getQuizByResultId($rid)
    {
        return ExamResult::query()
            ->join('quiz', 'result.quid', '=', 'quiz.quid')
            ->where('result.rid', $rid)
            ->select('result.*', 'quiz.*')
            ->first();
    }

    public function updateResult($rid, array $data)
    {
        return ExamResult::where('rid', $rid)->update($data);
    }

    public function getStudentExams()
    {
        return ExamStudent::with('exam')->where('studentId', auth('web')->id())->get();
    }

    public function findResultByExam($examId)
    {
        return ExamResult::where(['uid' => auth('web')->id(), 'quid' => $examId])->get();
    }


    public function createExamResult($data)
    {
        return ExamResult::create($data)->rid;
    }

    public function findResultById($resultId)
    {
        return  ExamResult::with(['exam'])->where(['uid' => auth('web')->id(), 'rid' => $resultId])->first();
    }

    public function getAnswersByResultId($resultId)
    {
        return  Answer::where(['uid' => auth('web')->id(), 'rid' => $resultId])->get();
    }

    public function getQuestions($qids)
    {
        if (empty($qids)) {
            $qids = [0];
        }

        if (is_string($qids)) {
            $qids = explode(',', $qids);
        }

        return Question::with('subject')
            ->whereIn('qid', $qids)
            ->orderByRaw("FIELD(qid, " . implode(',', $qids) . ")")
            ->get()
            ->toArray();
    }

    public function getOptions($qids)
    {
        if (empty($qids)) {
            $qids = [0];
        }

        if (is_string($qids)) {
            $qids = explode(',', $qids);
        }

        return Option::whereIn('qid', $qids)
            ->orderByRaw("FIELD(qid, " . implode(',', $qids) . ")")
            ->get()
            ->toArray();
    }

    public function findResultWithExam($rid)
    {
        return ExamResult::with('exam')->where('rid', $rid)->firstOrFail();
    }

    public function updateExamResult($examResult, array $data)
    {
        return $examResult->update($data);
    }

    public function saveAnswer($rid, $uid, array $data)
    {
        $result = ExamResult::with('exam')->findOrFail($rid);

        $qids = explode(',', $result->r_qids);
        $correctIncorrect = explode(',', $result->score_individual ?? '');
        $answers = $data['answer'] ?? [];
        $questionTypes = $data['question_type'] ?? [];

        // delete old answers for this result
        Answer::where('rid', $rid)->delete();

        foreach ($answers as $index => $answer) {
            $qid = $qids[$index] ?? null;
            if (!$qid) continue;

            $questionType = $questionTypes[$index] ?? null;

            $correctIncorrect[$index] = $this->processAnswer($rid, $uid, $qid, $questionType, $answer);
        }

        // update result
        $result->update([
            'score_individual' => implode(',', $correctIncorrect),
            'individual_time'  => $data['individual_time'] ?? $result->individual_time,
        ]);

        return true;
    }

    private function processAnswer($rid, $uid, $qid, $questionType, $answer)
    {
        $attempted = 0;
        $marks = 0;

        switch ($questionType) {
            /**
             * Multiple Choice (Single/Multiple)
             */
            case '1':
            case '2':
                $options = Option::where('qid', $qid)->pluck('score', 'oid')->toArray();

                foreach ($answer as $ansval) {
                    if (isset($options[$ansval])) {
                        $marks += $options[$ansval] > 0 ? $options[$ansval] : -1;
                        $this->insertAnswer($rid, $qid, $uid, $ansval, $options[$ansval]);
                        $attempted = 1;
                    }
                }

                if ($attempted) {
                    return $marks >= 0.99 ? 1 : 2; // Correct / Incorrect
                }
                return 0; // Not attempted

            /**
                 * Short Answer
                 */
            case '3':
                $options = Option::where('qid', $qid)->first();
                $validAnswers = $options ? array_map('strtoupper', array_map('trim', explode(',', $options->q_option))) : [];

                foreach ($answer as $ansval) {
                    if ($ansval !== '') {
                        $marks = in_array(strtoupper(trim($ansval)), $validAnswers) ? 1 : 0;
                        $this->insertAnswer($rid, $qid, $uid, $ansval, $marks);
                        $attempted = 1;
                    }
                }

                if ($attempted) {
                    return $marks == 1 ? 1 : 2;
                }
                return 0;

            /**
                 * Long Answer
                 */
            case '4':
                foreach ($answer as $ansval) {
                    if ($ansval !== '') {
                        $this->insertAnswer($rid, $qid, $uid, $ansval, 0);
                        $attempted = 1;
                    }
                }
                return $attempted ? 3 : 0; // 3 = Pending Manual Valuation

            /**
                 * Match the Column
                 */
            case '5':
                $options = Option::where('qid', $qid)->get();
                $validPairs = $options->map(fn($o) => $o->q_option . '___' . $o->q_option_match)->toArray();
                $marks = 0;

                foreach ($answer as $ansval) {
                    if ($ansval !== '0') {
                        $score = in_array($ansval, $validPairs) ? 1 / count($options) : 0;
                        $marks += $score;
                        $this->insertAnswer($rid, $qid, $uid, $ansval, $score);
                        $attempted = 1;
                    }
                }

                if ($attempted) {
                    return $marks == 1 ? 1 : 2;
                }
                return 0;

            default:
                return 0;
        }
    }

    private function insertAnswer($rid, $qid, $uid, $q_option, $score)
    {
        Answer::create([
            'rid'     => $rid,
            'qid'     => $qid,
            'uid'     => $uid,
            'q_option' => $q_option,
            'score_u' => $score,
        ]);
    }

    public function updateIndividualTime($rid, $individualTime)
    {
        return ExamResult::where('rid', $rid)
            ->update([
                'individual_time' => $individualTime,
            ]);
    }

    public function findQuestion(int $qid)
    {
        return Question::find($qid);
    }

    public function incrementCorrected(int $qid)
    {
        return Question::where('qid', $qid)->increment('no_time_corrected');
    }

    public function incrementIncorrected(int $qid)
    {
        return Question::where('qid', $qid)->increment('no_time_incorrected');
    }

    public function getStudentResults()
    {
        return ExamResult::with('exam')->where('uid', auth('web')->id())->get();
    }

    public function updateQuestionPerformance($qid, $status)
    {
        $query = Question::where('qid', $qid);

        $updateData = [
            'no_time_served' => DB::raw('no_time_served + 1'),
        ];

        if ($status == '0') {
            $updateData['no_time_unattempted'] = DB::raw('no_time_unattempted + 1');
        } elseif ($status == '1') {
            $updateData['no_time_corrected'] = DB::raw('no_time_corrected + 1');
        } elseif ($status == '2') {
            $updateData['no_time_incorrected'] = DB::raw('no_time_incorrected + 1');
        }

        return $query->update($updateData);
    }
}
