<?php

namespace App\Http\Controllers\Support;

use App\Services\QuestionService;
use App\Http\Controllers\Controller;
use App\Http\Requests\QuestionRequest;
use App\Http\Requests\QuestionUploadRequest;
use App\Interfaces\SubjectRepositoryInterface;
use App\Interfaces\QuestionRepositoryInterface;

class QuestionController extends Controller
{
    protected $questionRepository, $subjectRepository, $questionService;

    public function __construct(
        QuestionRepositoryInterface $questionRepository,
        SubjectRepositoryInterface $subjectRepository,
        QuestionService $questionService
    ) {
        $this->questionRepository = $questionRepository;
        $this->subjectRepository = $subjectRepository;
        $this->questionService = $questionService;
    }

    public function index()
    {
        $questions = $this->questionRepository->getAll();

        return view('support.questions', compact('questions'));
    }

    public function addquestion()
    {
        $subjects = $this->subjectRepository->getAll();
        $typeLabels = config('questions.types');

        return view('support.addquestion', compact('subjects', 'typeLabels'));
    }

    public function store(QuestionRequest $request)
    {

        $this->questionService->createWithOptions($request->all());

        return redirect()->route('support.questions.index')
            ->with('success', 'Question created successfully.');
    }

    public function destroy($id)
    {
        $this->questionRepository->delete($id);

        return redirect()->route('support.questions.index')
            ->with('success', 'Question deleted successfully.');
    }

    public function edit($id)
    {
        $question = $this->questionRepository->findWithOptions($id);
        $subjects = $this->subjectRepository->getAll();
        $typeLabels = config('questions.types');
        $question->question_type_code = array_search($question->question_type, $typeLabels);


        return view('support.editquestion', compact('question', 'subjects', 'typeLabels'));
    }

    public function update(QuestionRequest $request, $id)
    {
        $this->questionService->updateWithOptions($id, $request->validated());

        return redirect()->route('support.questions.index')
            ->with('success', 'Question updated successfully.');
    }

    public function subjectquestions()
    {
        $subjectWithQuestions = $this->questionRepository->findWithSubject();

        return view('support.subjectquestions', compact('subjectWithQuestions'));
    }

    public function deletesubjectquestions($cid)
    {
        $this->questionRepository->deleteSubjectQuestions($cid);

        return redirect()->back()->with('success', 'All questions for this subject deleted successfully.');
    }

    public function viewUpload()
    {
        $subjects = $this->subjectRepository->getAll();
        return view('support.uploadquestions', compact('subjects'));
    }

    public function uploadQuestions(QuestionUploadRequest $request)
    {

        $this->questionRepository->importQuestions($request->file('xlsfile'), $request->subject);

        return back()->with('success', 'Questions imported successfully.');
    }
}
