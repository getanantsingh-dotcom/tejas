<?php

namespace App\Imports;

use App\Models\Mcq;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class McqImport implements ToModel, WithHeadingRow
{
    protected $course_id;

    public function __construct($course_id)
    {
        $this->course_id = $course_id;
    }

    public function model(array $row)
    {
        return new Mcq([
            'course_id'      => $this->course_id,
            'question'       => $row['question'],
            'option_a'       => $row['option_a'],
            'option_b'       => $row['option_b'],
            'option_c'       => $row['option_c'],
            'option_d'       => $row['option_d'],
            'correct_option' => $row['correct_option'],
            'set_number'     => $row['set_number'],
        ]);
    }
}
