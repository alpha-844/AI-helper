<?php

namespace App\Enums;

enum PredictionResult: string {
    case PENDING = 'PENDING';
    case EXACT_SCORE = 'EXACT_SCORE';
    case CORRECT_RESULT = 'CORRECT_RESULT';
    case INCORRECT = 'INCORRECT';
}