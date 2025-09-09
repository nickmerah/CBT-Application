<?php

namespace App\Http\Controllers\Support;

use App\Http\Requests\ClassRequest;
use App\Http\Controllers\Controller;
use App\Interfaces\ClassRepositoryInterface;

class ClassController extends Controller
{
    protected $classRepository;

    public function __construct(ClassRepositoryInterface $classRepository)
    {
        $this->classRepository = $classRepository;
    }

    public function index()
    {
        $classes = $this->classRepository->getAll();

        return view('support.classes', compact('classes'));
    }

    public function store(ClassRequest $request)
    {

        $this->classRepository->store([
            'deptName' => $request->deptName,
        ]);

        return redirect()->route('support.classes.index')
            ->with('success', 'Class created successfully.');
    }

    public function show($id)
    {
        $class = $this->classRepository->find($id);

        if (request()->ajax()) {
            return response()->json($class);
        }

        return view('support.classes.show', compact('class'));
    }

    public function update(ClassRequest $request, $id)
    {
        $this->classRepository->update($id, [
            'deptName' => $request->deptName,
        ]);

        return redirect()->route('support.classes.index')
            ->with('success', 'Class updated successfully.');
    }

    public function destroy($id)
    {
        $this->classRepository->delete($id);

        return redirect()->route('support.classes.index')
            ->with('success', 'Class deleted successfully.');
    }
}
