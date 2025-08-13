<?php

namespace App\Enums;

enum QuizType: string
{
    case Essay = 'essay';
    case MultipleChoice = 'multiple_choice';

    public function getLabel()
    {
        return match ($this) {
            self::Essay => 'Esai',
            self::MultipleChoice => 'Pilihan ganda',
        };
    }
}
