<?php

namespace App\Services;

use App\Interfaces\StudentRepositoryInterface;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class StudentService
{
    protected $studentRepository;

    public function __construct(StudentRepositoryInterface $studentRepository)
    {
        $this->studentRepository = $studentRepository;
    }

    public function uploadStudent(Request $request)
    {
        // Expected headers
        $expectedHeaders = ['registration_no', 'first_name', 'last_name', 'other_name'];

        // Open file
        $file = fopen($request->file('file')->getRealPath(), 'r');
        $headers = fgetcsv($file);

        if ($headers !== $expectedHeaders) {
            throw new \Exception('Invalid CSV headers. Expected: ' . implode(', ', $expectedHeaders));
        }

        $line = 1;
        while (($row = fgetcsv($file)) !== false) {
            $line++;
            $data = array_combine($headers, $row);

            // Validate each row
            $validator = Validator::make($data, [
                'registration_no' => 'required|string|max:20',
                'first_name'      => 'required|string|max:50',
                'last_name'       => 'required|string|max:50',
                'other_name'      => 'nullable|string|max:50',
            ]);

            if ($validator->fails()) {
                throw new \Exception("Error on line $line: " . implode(', ', $validator->errors()->all()));
            }

            $data['dept'] = $request->dept;

            $this->studentRepository->store($data);
        }

        fclose($file);
    }
}
