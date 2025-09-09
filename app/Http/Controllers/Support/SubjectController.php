<?php

namespace App\Http\Controllers\Support;

use App\Http\Controllers\Controller;
use App\Http\Requests\SubjectRequest;
use App\Interfaces\SubjectRepositoryInterface;


class SubjectController extends Controller
{

    protected $subjectRepository;

    public function __construct(SubjectRepositoryInterface $subjectRepository)
    {
        $this->subjectRepository = $subjectRepository;
    }

    public function index()
    {
        $subjects = $this->subjectRepository->getAll();

        return view('support.subjects', compact('subjects'));
    }

    public function store(SubjectRequest $request)
    {

        $this->subjectRepository->store([
            'category_name' => $request->category_name,
        ]);

        return redirect()->route('support.subjects.index')
            ->with('success', 'Subject created successfully.');
    }

    public function show($id)
    {
        $subject = $this->subjectRepository->find($id);

        if (request()->ajax()) {
            return response()->json($subject);
        }

        return view('support.subjects.show', compact('subject'));
    }

    public function update(SubjectRequest $request, $id)
    {
        $this->subjectRepository->update($id, [
            'category_name' => $request->category_name,
        ]);

        return redirect()->route('support.subjects.index')
            ->with('success', 'Subject updated successfully.');
    }

    public function destroy($id)
    {
        $this->subjectRepository->delete($id);

        return redirect()->route('support.subjects.index')
            ->with('success', 'Subject deleted successfully.');
    }

    public function getQuestionCount($id)
    {
        $subject = $this->subjectRepository->getSubjectWithCount($id);

        if (!$subject) {
            return response()->json(['count' => 0]);
        }

        return response()->json(['count' => $subject->questions_count]);
    }
}
