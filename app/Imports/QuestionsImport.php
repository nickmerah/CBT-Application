<?php

namespace App\Imports;

use App\Models\Support\Question;
use App\Models\Support\Option;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\Log;

class QuestionsImport implements ToCollection, WithHeadingRow
{
    protected $cid;

    public function __construct($cid)
    {
        $this->cid = $cid;
    }

    public function collection(Collection $rows)
    {
        $typesById = config('questions.types_by_id');

        foreach ($rows as $row) {

            $typeLabel = $typesById[$row['questiontype']] ?? null;

            if (!$typeLabel) {
                continue;
            }

            $question = Question::updateOrCreate(
                [
                    'question' => $row['question'],
                    'cid'      => $this->cid,
                ],
                [
                    'question_type' => $typeLabel,
                    'description'   => $row['description'] ?? null,
                    'lid'           => 0,
                    'no_time_served'      => 0,
                    'no_time_corrected'   => 0,
                    'no_time_incorrected' => 0,
                    'no_time_unattempted' => 0,
                ]
            );

            $question->options()->delete();

            for ($i = 1; $i <= 5; $i++) {
                $key = "option$i";

                if (!empty($row[$key])) {
                    Option::create([
                        'qid'      => $question->qid,
                        'q_option' => trim($row[$key]),
                        'score'    => $this->calculateScore($row['correct_option_number'], $i, $typeLabel),
                    ]);
                }
            }
        }
    }

    protected function calculateScore($correctOptionNumber, $currentIndex, $typeLabel)
    {
        $corrects = array_map('trim', explode(',', (string)$correctOptionNumber));

        if (!in_array($currentIndex, $corrects)) {
            return 0;
        }

        if ($typeLabel === 'Multiple Choice Multiple Answer') {
            $count = count($corrects);
            return $count > 0 ? round(1 / $count, 2) : 0;
        }

        return 1;
    }
}
