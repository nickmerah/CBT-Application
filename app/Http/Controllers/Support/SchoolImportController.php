<?php

namespace App\Http\Controllers\Support;

use App\Http\Controllers\Controller;
use App\Services\SchoolImportService;
use App\Services\StudentImportService;
use Symfony\Component\HttpFoundation\Response;

class SchoolImportController extends Controller
{
    public function import(SchoolImportService $importService)
    {
        try {
            $result = $importService->import();

            return response()->json([
                'message' => 'Import completed successfully',
                'schools' => $result['schools_count'],
                'new_users' => $result['new_users_count'],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Import failed',
                'details' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function importStudentBySchool(StudentImportService $importService)
    {
        $schoolSubdomain = auth('admin')->user()->school->subdomain ?? "";

        if ($schoolSubdomain === "") {
            return response()->json([
                'error'   => 'Import failed',
                'details' => 'No subdomain found for current school.'
            ], Response::HTTP_BAD_REQUEST);
        }

        try {
            $result = $importService->importStudents($schoolSubdomain);

            return response()->json([
                'message'      => 'Import completed successfully',
                'total'        => $result['students_count'] ?? 0,
                'new_classes'  => $result['new_classes_count'] ?? 0,
                'updated'      => $result['updated_students_count'] ?? 0,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error'   => 'Import failed',
                'details' => $e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
