<?php

namespace App\Providers;

use App\Repositories\ExamRepository;
use App\Repositories\UserRepository;
use App\Repositories\ClassRepository;
use Illuminate\Support\Facades\Blade;
use App\Repositories\AnswerRepository;
use App\Repositories\StudentRepository;
use App\Repositories\SubjectRepository;
use Illuminate\Support\ServiceProvider;
use App\Repositories\QuestionRepository;
use App\Interfaces\ExamRepositoryInterface;
use App\Interfaces\UserRepositoryInterface;
use App\Interfaces\ClassRepositoryInterface;
use App\Interfaces\AnswerRepositoryInterface;
use App\Interfaces\StudentRepositoryInterface;
use App\Interfaces\SubjectRepositoryInterface;
use App\Interfaces\QuestionRepositoryInterface;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $bindings = [
            SubjectRepositoryInterface::class => SubjectRepository::class,
            UserRepositoryInterface::class => UserRepository::class,
            ClassRepositoryInterface::class => ClassRepository::class,
            StudentRepositoryInterface::class => StudentRepository::class,
            QuestionRepositoryInterface::class => QuestionRepository::class,
            ExamRepositoryInterface::class => ExamRepository::class,
            AnswerRepositoryInterface::class => AnswerRepository::class,
        ];

        foreach ($bindings as $interface => $implementation) {
            $this->app->bind($interface, $implementation);
        }

        $this->app->singleton('apikeys.config', function () {

            return [
                'PORTAL_PUBLIC_KEY' => env('PORTAL_PUBLIC_KEY'),
                'PORTAL_SECRET_KEY' => env('PORTAL_SECRET_KEY'),
            ];
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Blade::directive('duration', function ($minutes) {
            return "<?php
            \$h = intdiv($minutes, 60);
            \$m = $minutes % 60;
            echo (\$h ? \$h.' '.Str::plural('Hour', \$h).(\$m ? ' '.\$m.' '.Str::plural('minute', \$m) : '') : \$m.' '.Str::plural('minute', \$m));
        ?>";
        });
    }
}
