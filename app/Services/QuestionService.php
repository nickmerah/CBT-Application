<?php

namespace App\Services;

use App\Interfaces\QuestionRepositoryInterface;
use Illuminate\Support\Facades\DB;

class QuestionService
{
    protected $questionRepository;

    public function __construct(QuestionRepositoryInterface $questionRepository)
    {
        $this->questionRepository = $questionRepository;
    }

    public function createWithOptions(array $data)
    {
        return DB::transaction(function () use ($data) {
            $questionType = config('questions.types')[$data['qtype']] ?? $data['qtype'];

            $question = $this->questionRepository->createQuestion([
                'question_type' => $questionType,
                'question'      => $data['question'],
                'description'   => $data['description'] ?? null,
                'cid'           => $data['cid'],
            ]);

            if (isset($data['option']) && in_array($data['qtype'], ['mcsa', 'mcma', 'mc'])) {
                $options = $data['option'];
                $correct = $data['score'] ?? [];

                if ($data['qtype'] === 'mcsa') {
                    // Single Answer
                    foreach ($options as $index => $opt) {
                        $this->questionRepository->createOption([
                            'qid'            => $question->qid,
                            'q_option'       => $opt,
                            'q_option_match' => null,
                            'score'          => ((int)$correct === $index) ? 1 : 0,
                        ]);
                    }
                } elseif ($data['qtype'] === 'mcma') {
                    // Multiple Answers
                    $correct = is_array($correct) ? $correct : [];
                    $countCorrect = count($correct);
                    $scoreValue = $countCorrect > 0 ? (1 / $countCorrect) : 0;

                    foreach ($options as $index => $opt) {
                        $this->questionRepository->createOption([
                            'qid'            => $question->qid,
                            'q_option'       => $opt,
                            'q_option_match' => null,
                            'score'          => in_array($index, $correct) ? $scoreValue : 0,
                        ]);
                    }
                } elseif ($data['qtype'] === 'mc') {
                    // Match the Column
                    $colA = $data['colA'] ?? [];
                    $colB = $data['colB'] ?? [];

                    foreach ($colA as $i => $aVal) {
                        $this->questionRepository->createOption([
                            'qid'            => $question->qid,
                            'q_option'       => $aVal,
                            'q_option_match' => $colB[$i] ?? null,
                            'score'          => 1,
                        ]);
                    }
                }
            }

            // 3. SA / LA
            if (in_array($data['qtype'], ['sa', 'la']) && isset($data['answer'])) {
                $this->questionRepository->createOption([
                    'qid'            => $question->qid,
                    'q_option'       => $data['answer'],
                    'q_option_match' => null,
                    'score'          => 1,
                ]);
            }

            return $question;
        });
    }

    public function updateWithOptions(int $id, array $data)
{
    return DB::transaction(function () use ($id, $data) {
        // Find existing question
        $question = $this->questionRepository->findById($id);

        if (!$question) {
            throw new \Exception("Question not found.");
        }

        // Map qtype code to full name or keep code if that's what you store
        $questionType = config('questions.types')[$data['qtype']] ?? $data['qtype'];

        // 1. Update question
        $question->update([
            'question_type' => $questionType,
            'question'      => $data['question'],
            'description'   => $data['description'] ?? null,
            'cid'           => $data['cid'],
        ]);

        // 2. Delete old options
        $question->options()->delete();

        // 3. Insert new options
        if (isset($data['option']) && in_array($data['qtype'], ['mcsa', 'mcma', 'mc'])) {
            $options = $data['option'];
            $correct = $data['score'] ?? [];

            if ($data['qtype'] === 'mcsa') {
                // Single Answer
                foreach ($options as $index => $opt) {
                    $this->questionRepository->createOption([
                        'qid'            => $question->qid,
                        'q_option'       => $opt,
                        'q_option_match' => null,
                        'score'          => ((int)$correct === $index) ? 1 : 0,
                    ]);
                }
            } elseif ($data['qtype'] === 'mcma') {
                // Multiple Answers
                $correct = is_array($correct) ? $correct : [];
                $countCorrect = count($correct);
                $scoreValue = $countCorrect > 0 ? (1 / $countCorrect) : 0;

                foreach ($options as $index => $opt) {
                    $this->questionRepository->createOption([
                        'qid'            => $question->qid,
                        'q_option'       => $opt,
                        'q_option_match' => null,
                        'score'          => in_array($index, $correct) ? $scoreValue : 0,
                    ]);
                }
            } elseif ($data['qtype'] === 'mc') {
                // Match the Column
                $colA = $data['colA'] ?? [];
                $colB = $data['colB'] ?? [];

                foreach ($colA as $i => $aVal) {
                    $this->questionRepository->createOption([
                        'qid'            => $question->qid,
                        'q_option'       => $aVal,
                        'q_option_match' => $colB[$i] ?? null,
                        'score'          => 1,
                    ]);
                }
            }
        }

        // 4. SA / LA
        if (in_array($data['qtype'], ['sa', 'la']) && isset($data['answer'])) {
            $this->questionRepository->createOption([
                'qid'            => $question->qid,
                'q_option'       => $data['answer'],
                'q_option_match' => null,
                'score'          => 1,
            ]);
        }

        return $question;
    });
}

}
