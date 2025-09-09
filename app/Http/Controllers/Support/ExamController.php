<?php

namespace App\Http\Controllers\Support;

use Illuminate\Http\Request;
use App\Services\ExamResultService;
use App\Http\Controllers\Controller;
use App\Interfaces\ExamRepositoryInterface;
use App\Interfaces\ClassRepositoryInterface;
use App\Interfaces\AnswerRepositoryInterface;
use App\Interfaces\SubjectRepositoryInterface;

class ExamController extends Controller
{
    protected $examRepository, $subjectRepository, $classRepository, $answerRepository, $examResultService;

    public function __construct(
        ExamRepositoryInterface $examRepository,
        SubjectRepositoryInterface $subjectRepository,
        ClassRepositoryInterface $classRepository,
        AnswerRepositoryInterface $answerRepository,
        ExamResultService $examResultService
    ) {
        $this->examRepository = $examRepository;
        $this->subjectRepository = $subjectRepository;
        $this->classRepository = $classRepository;
        $this->answerRepository = $answerRepository;
        $this->examResultService = $examResultService;
    }

    public function index()
    {
        $exams = $this->examRepository->getAll();

        return view('support.exams', compact('exams'));
    }

    public function destroy($id)
    {
        $this->examRepository->delete($id);

        return redirect()->route('support.exams.index')
            ->with('success', 'Examination deleted successfully.');
    }

    public function addexam()
    {
        $subjects = $this->subjectRepository->getAll();

        return view('support.addexam', compact('subjects'));
    }

    public function store(Request $request)
    {
        try {
            $this->examRepository->createExam($request->all());

            return redirect()->route('support.exams.index')
                ->with('success', 'Exam created successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error creating exam, try Again ');
        }
    }

    public function editExam($id)
    {
        $exam = $this->examRepository->findWithSubjects($id);
        $subjects = $this->subjectRepository->getAll();

        $selectedQuestions = $exam->subjects->pluck('pivot.no_of_questions', 'cid');

        return view('support.editexam', compact('exam', 'subjects', 'selectedQuestions'));
    }

    public function updateExam(Request $request, $id)
    {
        try {
            $this->examRepository->updateExam($id, $request->all());

            return redirect()->route('support.exams.index')
                ->with('success', 'Exam updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error updating exam, try Again');
        }
    }

    public function viewExamStudents()
    {
        $exams = $this->examRepository->getExamStudents();

        $classes = $this->classRepository->getAll();

        return view('support.examstudents', compact('exams', 'classes'));
    }

    public function uploadExamStudents(Request $request)
    {
        $this->examRepository->saveExamStudents($request->all());

        return redirect()->route('support.examstudents')
            ->with('success', 'Students Assigned to Examination successfully.');
    }

    public function viewStudentsExam($examId)
    {
        $studentExams = $this->examRepository->getStudentsExam($examId);

        if ($studentExams->isEmpty()) {
            return redirect()->route('support.examstudents')->with('error', 'No students have been assigned to the examination.');
        }

        $classes = $this->classRepository->getAll();

        return view('support.studentsexam', compact('studentExams', 'classes'));
    }

    public function removeStudentsExam($examId, Request $request)
    {
        $studentlist = $request->only('students');
        $this->examRepository->deleteStudentsExam($examId, $studentlist);

        return redirect()->back()->with('success', 'Selected students have been removed from the examination.');
    }

    public function viewExamResults()
    {
        $exams = $this->examRepository->getAll();
        $classes = $this->classRepository->getAll();

        return view('support.examsresults', compact('exams', 'classes'));
    }

    public function fetchResults(Request $request)
    {
        $results = $this->examRepository->fetchResults($request->all());
        return response()->json(['data' => $results]);
    }

    public function removeExamResult($resultId)
    {
        $this->examRepository->deleteExamResult($resultId);

        return response()->json(['success' => true]);
    }

    public function viewExamResult($resultId)
    {
        $myresultdetails = $this->examResultService->getExamResultDetails($resultId);

        return view('support.examresultdetails', compact('myresultdetails'));
    }

    public function assignExamScore(Request $request, $rid)
    {
        $this->examResultService->assignExamScore(
            $request->input('rid'),
            $request->input('qid'),
            $request->input('qscore')
        );

        return redirect()->route('support.examsresult', $rid);
    }

    public function getExams($examstatus = null)
    {
        $exams = $this->examRepository->getStudentExams();

        if ($examstatus === 'active') {
            $exams = $exams->filter(function ($examStudent) {
                return now()->lt($examStudent->exam->end_date);
            });
        }

        return view('student.exams', compact('exams', 'examstatus'));
    }

    public function viewExam($examId)
    {
        $exam = $this->examRepository->find($examId);

        if (is_null($exam)) {
            return redirect()->route('exam')->with('error', 'Invalid Exam or Exam does not exist.');
        }

        return view('student.viewexam', compact('exam'));
    }

    public function startExam($examId)
    {
        return $this->examResultService->startExam($examId);
    }

    public function attemptExam($resultId)
    {
        $response = $this->examResultService->handleAttemptExam($resultId);

        if (isset($response['error'])) {
            return redirect()->route($response['redirect'])
                ->with('error', $response['error']);
        }

        return view($response['view'], $response['data']);
    }


    public function submitResult($resultId)
    {
        try {
            $submitted = $this->examResultService->submitExamResult($resultId);

            if ($submitted) {
                session()->flash(
                    'message',
                    "<div class='alert alert-success'>Exam has been Submitted Successfully. 
                 <a href='" . route('viewresult', ['resultId' => $resultId]) . "'>View Result</a>
                 </div>"
                );
            } else {
                session()->flash(
                    'message',
                    "<div class='alert alert-danger'>Error in Submitting Exam</div>"
                );
            }
            return redirect()->route('examresult', ['resultId' => $resultId]);
        } catch (\Exception $e) {
            session()->flash('message', "<div class='alert alert-danger'>Something went wrong</div>");
            return redirect()->route('exam');
        }
    }

    public function saveAnswer(Request $request)
    {
        try {
            $submitted = $this->examResultService->saveAnswer($request->all());

            if ($submitted) {
                return response()->json([
                    'status'  => 'success',
                    'message' => 'Answer saved successfully'
                ]);
            }

            return response()->json([
                'status'  => 'error',
                'message' => 'Something went wrong'
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function setIndividualTime(Request $request)
    {
        try {
            $rid = $request->input('rid');
            $individualTime = $request->input('individual_time');

            if (!$rid || !$individualTime) {
                return response()->json(['status' => 'error', 'message' => 'Missing data']);
            }

            $rid = $request->input('rid');
            $individualTime = $request->input('individual_time');

            $updated = $this->examResultService->setIndividualTime($rid, $individualTime);

            if ($updated) {
                return response()->json(['status' => 'success']);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function assignScore(Request $request, $resultId)
    {
        $qnos = (array) $request->input('qno');
        $scores = (array) $request->input('score');

        foreach ($qnos as $index => $qno) {
            $score = $scores[$index] ?? 0;
            $this->examResultService->assignScore($resultId, (int) $qno, (int) $score);
        }

        return response()->json(['status' => 'success']);
    }

    public function examResult()
    {
        return view('student.examresult');
    }

    public function getResults($examstatus = null)
    {
        $results = $this->examRepository->getStudentResults();

        return view('student.results', compact('results'));
    }

    public function viewResult($resultId)
    {
        $myresultdetails = $this->examResultService->getExamResultDetails($resultId);
        $result = $myresultdetails['results'] ?? null;

        if ($error = $this->examResultService->validateResultAccess($result)) {
            return redirect()->route('result')->with('error', $error);
        }

        return view('student.result', compact('myresultdetails'));
    }
}
