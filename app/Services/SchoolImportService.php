<?php

namespace App\Services;

use App\Models\Support\School;
use App\Models\Support\AdminUser;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;

class SchoolImportService
{

    public function import(): array
    {
        $apikeys = app('apikeys.config');

        $response = Http::withHeaders([
            'X-Public-Key' => $apikeys['PORTAL_PUBLIC_KEY'],
            'X-Secret-Key' => $apikeys['PORTAL_SECRET_KEY'],
        ])->get('https://portal.commandschools.sch.ng/api/external/school-domains');

        if (! $response->successful()) {
            throw new \Exception('Failed to fetch schools');
        }

        $schools = collect($response->json('data'));
        $newUsersCount = 0;

        DB::transaction(function () use ($schools, &$newUsersCount) {
            $records = $schools->map(fn($school) => [
                'sid'    => $school['id'],
                'name'   => trim($school['name']),
                'domain' => $school['domain'],
                'subdomain' => $school['subdomain'],
            ])->toArray();

            School::upsert($records, ['sid'], ['name', 'domain', 'subdomain']);

            $existingUsernames = AdminUser::pluck('username')->toArray();

            $newUsers = $schools->reject(
                fn($school) =>
                in_array($school['subdomain'], $existingUsernames)
            )->map(function ($school) {
                $username = $school['subdomain'];
                return [
                    'username'    => $username,
                    'user_status' => 'Active',
                    'school_id'   => $school['id'],
                    'password'    => Hash::make(ucwords($username) . '@123'),
                ];
            })->values()->toArray();

            if (!empty($newUsers)) {
                AdminUser::insert($newUsers);
                $newUsersCount = count($newUsers);
            }
        });

        return [
            'schools_count'   => $schools->count(),
            'new_users_count' => $newUsersCount,
        ];
    }
}
