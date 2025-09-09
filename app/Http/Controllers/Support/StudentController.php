<?php

namespace App\Http\Controllers\Support;

use Illuminate\Http\Request;
use App\Services\StudentService;
use App\Http\Controllers\Controller;
use App\Http\Requests\AssignStudentRequest;
use App\Http\Requests\StudentRequest;
use App\Http\Requests\StudentUploadRequest;
use App\Interfaces\ClassRepositoryInterface;
use App\Interfaces\StudentRepositoryInterface;

class StudentController extends Controller
{
    protected $studentRepository, $classRepository, $studentService;

    public function __construct(
        StudentRepositoryInterface $studentRepository,
        ClassRepositoryInterface $classRepository,
        StudentService $studentService
    ) {
        $this->studentRepository = $studentRepository;
        $this->classRepository = $classRepository;
        $this->studentService = $studentService;
    }

    public function index()
    {
        $students = $this->studentRepository->getAll();
        $classes = $this->classRepository->getAll();

        return view('support.students', compact('students', 'classes'));
    }

    public function store(StudentRequest $request)
    {

        $this->studentRepository->store([
            'registration_no' => $request->registration_no,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'other_name' => $request->other_name,
            'dept' => $request->dept,
            'user_status' => $request->user_status,
        ]);

        return redirect()->route('support.students.index')
            ->with('success', 'Student created successfully.');
    }

    public function show($id)
    {
        $student = $this->studentRepository->find($id);

        if (request()->ajax()) {
            return response()->json($student);
        }

        return view('support.students.show', compact('student'));
    }

    public function update(StudentRequest $request, $id)
    {
        $data = [
            'registration_no' => $request->registration_no,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'other_name' => $request->other_name,
            'dept' => $request->dept,
            'user_status' => $request->user_status,
        ];

        $this->studentRepository->update($id, $data);

        return redirect()->route('support.students.index')
            ->with('success', 'Student updated successfully.');
    }

    public function destroy($id)
    {
        $this->studentRepository->delete($id);

        return redirect()->route('support.students.index')
            ->with('success', 'Student deleted successfully.');
    }

    public function viewUpload()
    {
        $classes = $this->classRepository->getAll();
        return view('support.uploadstudents', compact('classes'));
    }

    public function bulkUpload(StudentUploadRequest $request)
    {

        try {
            $this->studentService->uploadStudent($request);
        } catch (\Exception $e) {
            return back()->withErrors(['file' => $e->getMessage()]);
        }

        return redirect()->route('support.students.index')
            ->with('success', 'Students uploaded successfully.');
    }

    public function getStudents($classId)
    {
        $students = $this->studentRepository->getStudentsByClass($classId);

        return response()->json($students);
    }

    public function assignStudenttoExam(AssignStudentRequest $request)
    {
        $this->studentRepository->assignStudentstoExam($request->validated());

        return redirect()->back()->with('success', 'Students assigned successfully.');
    }
}
