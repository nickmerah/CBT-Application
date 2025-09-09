<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('exam_subject', function (Blueprint $table) {
            $table->id();

            // Match the column types of parent tables!
            $table->unsignedInteger('exam_id');
            $table->unsignedInteger('subject_id');

            $table->integer('no_of_questions');
            $table->text('qids')->nullable();

            $table->foreign('exam_id')->references('quid')->on('quiz')->onDelete('cascade');
            $table->foreign('subject_id')->references('cid')->on('category')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
