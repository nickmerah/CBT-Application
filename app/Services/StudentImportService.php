<?php

namespace App\Services;

use App\Models\Support\School;
use App\Models\Support\Classes;
use App\Models\Support\Student;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;

class StudentImportService
{
    protected int $schoolId = 0;
    protected array $apikeys;

    public function __construct()
    {
        $this->apikeys  = app('apikeys.config');
    }

    public function importStudents(string $schoolSubdomain): array
    {
        $page       = 1;
        $lastPage   = 1;

        $studentsCount   = 0;
        $newClassesCount = 0;
        $updatedCount    = 0;
        $this->schoolId = $this->getSchoolId($schoolSubdomain);

        do {
            $data = $this->fetchStudentsPage($schoolSubdomain, $page);
            $students   = $data['data'] ?? [];
            $pagination = $data['pagination'] ?? [];
            $lastPage   = $pagination['last_page'] ?? 1;

            $studentsCount += count($students);

            if (empty($students)) {
                $page++;
                continue;
            }

            $newClassesCount += $this->processClasses($students);

            $updatedCount += $this->processStudents($students);

            $page++;
        } while ($page <= $lastPage);

        return [
            'students_count'        => $studentsCount,
            'new_classes_count'     => $newClassesCount,
            'updated_students_count' => $updatedCount,
        ];
    }

    protected function fetchStudentsPage(string $schoolSubdomain, int $page): array
    {
        $response = Http::withHeaders([
            'X-Public-Key' => $this->apikeys['PORTAL_PUBLIC_KEY'],
            'X-Secret-Key' => $this->apikeys['PORTAL_SECRET_KEY'],
        ])->get("https://portal.commandschools.sch.ng/api/external/schools/{$schoolSubdomain}/students/detailed", [
            'page'     => $page,
            'per_page' => 50,
        ]);

        if (! $response->successful()) {
            throw new \Exception("API request failed on page {$page}");
        }

        return $response->json();
    }

    protected function processClasses(array $students): int
    {
        $classesData = collect($students)->map(function ($stu) {

            $deptName = $stu['department']
                ? ($stu['department']['name'] ?? '') . '-' . ($stu['class']['name'] ?? '')
                : ($stu['class']['name'] ?? '');

            $deptName = strtoupper($deptName);

            return [
                'school_id'       => $this->schoolId,
                'portal_dept_id'  => $stu['department']['id'] ?? 0,
                'portal_class_id' => $stu['class']['id'] ?? 0,
                'deptName'        => $deptName ?? 0,
            ];
        })
            ->unique(fn($c) => $c['school_id'] . '-' . $c['portal_dept_id'] . '-' . $c['portal_class_id'] . '-' . $c['deptName'])
            ->values()
            ->toArray();

        return Classes::insertOrIgnore($classesData);
    }

    protected function processStudents(array $students): int
    {
        $classMap = Classes::where('school_id', $this->schoolId)
            ->get()
            ->keyBy(fn($c) => $c->portal_dept_id . '-' . $c->portal_class_id . '-' . $c->deptName);

        $studentData = collect($students)->map(function ($stu) use ($classMap) {
            $deptName = $stu['department']
                ? ($stu['department']['name'] ?? '') . '-' . ($stu['class']['name'] ?? '')
                : ($stu['class']['name'] ?? '');

            $deptName = strtoupper($deptName);

            $classKey = ($stu['department']['id'] ?? 0) . '-' . ($stu['class']['id'] ?? 0) . '-' . $deptName;
            $registration_no = strtoupper($stu['admission_no']);

            return [
                'registration_no' => $registration_no,
                'password'        => Hash::make($registration_no,  ['rounds' => 6]),
                'first_name'      => strtoupper($stu['firstname']) ?? '',
                'last_name'       => strtoupper($stu['lastname']) ?? '',
                'other_name'      => strtoupper($stu['other_names']) ?? '',
                'dept'            => $classMap[$classKey]->deptID,
                'school_id'       => $this->schoolId,
                'portal_dept_id'  => $stu['department']['id'] ?? 0,
                'portal_class_id' => $stu['class']['id'] ?? 0,
            ];
        })->toArray();

        Student::upsert(
            $studentData,
            ['registration_no'],
            ['first_name', 'last_name', 'other_name', 'dept', 'school_id', 'portal_dept_id', 'portal_class_id']
        );

        return count($studentData);
    }

    private function getSchoolId(string $schoolSubdomain): int
    {
        return School::where('subdomain', $schoolSubdomain)->value('sid') ?? 0;
    }
}
