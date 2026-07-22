<?php

namespace App\Enums;

enum AiTaskType: string
{
    case QuizDraftGeneration = 'quiz_draft_generation';
    case DocumentToQuiz = 'document_to_quiz';
    case AnswerAnalysis = 'answer_analysis';
    case ResultInterpretation = 'result_interpretation';
}
