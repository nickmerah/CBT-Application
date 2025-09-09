<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Support\ExamController;
use App\Http\Controllers\Support\UserController;
use App\Http\Controllers\Student\LoginController;
use App\Http\Controllers\Support\ClassController;
use App\Http\Controllers\Support\StudentController;
use App\Http\Controllers\Support\SubjectController;
use App\Http\Controllers\Support\QuestionController;
use App\Http\Controllers\Support\AdminLoginController;
use App\Http\Controllers\Support\SchoolImportController;


Route::get('/', [LoginController::class, 'welcome'])->name('home');
Route::post('login', [LoginController::class, 'login'])->name('login');

Route::middleware('auth')->group(function () {
    Route::get('logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('dashboard', [LoginController::class, 'home'])->name('dashboard');
    Route::get('profile', [UserController::class, 'profile'])->name('profile');
    Route::get('exam/{examstatus?}', [ExamController::class, 'getExams'])->name('exam');
    Route::get('viewexam/{examId}', [ExamController::class, 'viewExam'])->name('viewexam');
    Route::get('startexam/{examId}', [ExamController::class, 'startExam'])->name('startexam');
    Route::get('attemptexam/{resultId}', [ExamController::class, 'attemptExam'])->name('attemptexam');
    Route::match(['get', 'post'], 'submitexam/{resultId}', [ExamController::class, 'submitResult'])
        ->name('submitexam');
    Route::match(['get', 'post'], 'examresult/{resultId}', [ExamController::class, 'examResult'])
        ->name('examresult');
    Route::post('saveanswer', [ExamController::class, 'saveAnswer'])->name('saveanswer');
    Route::post('setindividualtime', [ExamController::class, 'setIndividualTime'])->name('setindividualtime');
    Route::post('exam/{resultId}/assign-score', [ExamController::class, 'assignScore'])->name('assignScore');
    Route::get('result', [ExamController::class, 'getResults'])->name('result');
    Route::get('viewresult/{resultId}', [ExamController::class, 'viewResult'])->name('viewresult');
});


Route::prefix('support')->name('support.')->group(function () {
    Route::get('/', [AdminLoginController::class, 'welcome'])->name('welcome');
    Route::post('login', [AdminLoginController::class, 'login'])->name('login');

    Route::middleware('auth:admin')->group(function () {
        Route::get('logout', [AdminLoginController::class, 'logout'])->name('logout');
        Route::get('dashboard', [AdminLoginController::class, 'home'])->name('dashboard');
        Route::resource('subjects', SubjectController::class);
        Route::get('/subjects/{id}/questions/count', [SubjectController::class, 'getQuestionCount']);
        Route::resource('users', UserController::class);
        Route::resource('classes', ClassController::class);
        Route::resource('students', StudentController::class);
        Route::get('uploadstudents', [StudentController::class, 'viewUpload'])->name('uploadstudents');
        Route::post('uploadstudents', [StudentController::class, 'bulkUpload']);
        Route::get('/studentsbyclass/{classid}', [StudentController::class, 'getStudents'])
            ->name('studentsbyclass');
        Route::post('assignstudents', [StudentController::class, 'assignStudenttoExam'])->name('assignstudents');
        Route::resource('questions', QuestionController::class);
        Route::get('addquestion', [QuestionController::class, 'addquestion'])->name('addquestion');
        Route::get('subjectquestions', [QuestionController::class, 'subjectquestions'])->name('subjectquestions');
        Route::delete('subjects/{cid}/questions', [QuestionController::class, 'deletesubjectquestions'])->name('subjectquestions.destroy');
        Route::get('uploadquestions', [QuestionController::class, 'viewUpload'])->name('uploadquestions');
        Route::post('uploadquestions', [QuestionController::class, 'uploadQuestions'])->name('uploadquestions');
        Route::resource('exams', ExamController::class);
        Route::get('addexam', [ExamController::class, 'addexam'])->name('addexam');
        Route::get('exams/{exam}/edit', [ExamController::class, 'editExam'])->name('exams.edit');
        Route::put('exams/{exam}', [ExamController::class, 'updateExam'])->name('exams.update');
        Route::get('examstudents', [ExamController::class, 'viewExamStudents'])->name('examstudents');
        Route::post('examstudents', [ExamController::class, 'uploadExamStudents']);
        Route::get('studentsexam/{exam}', [ExamController::class, 'viewStudentsExam'])->name('studentsexam');
        Route::delete('studentsexam/{exam}', [ExamController::class, 'removeStudentsExam'])->name('removestudentsexam');
        Route::get('examsresults', [ExamController::class, 'viewExamResults'])->name('examsresults');
        Route::get('/exams/results/fetch', [ExamController::class, 'fetchResults'])->name('examsresults.fetch');
        Route::get('examsresult/{resultId}', [ExamController::class, 'viewExamResult'])->name('examsresult');
        Route::delete('deletexamsresult/{resultId}', [ExamController::class, 'removeExamResult'])->name('deletexamsresult');
        Route::post('assignexamscore/{resultId}', [ExamController::class, 'assignScore'])->name('assignexamscore');

        //imports
        Route::get('import-schools', [SchoolImportController::class, 'import']);
        Route::view('imports', 'support.schoolimport')->name('imports');

        Route::view('importstudents', 'support.studentimport')->name('importstudents');
        Route::get('studentimport/{school}', [SchoolImportController::class, 'importStudentBySchool'])->name('studentimport');
    });
});
