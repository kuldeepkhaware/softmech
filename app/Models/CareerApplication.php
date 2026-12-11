<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CareerApplication extends Model
{
    protected $table = 'career_applications';

    protected $fillable = [
        'full_name',
        'email',
        'mobile',
        'dob',
        'gender',
        'city',
        'address',
        'position',
        'experience',
        'company',
        'designation',
        'current_ctc',
        'expected_ctc',
        'notice_period',
        'linkedin',
        'qualification',
        'university',
        'passing_year',
        'resume_path',
        'resume_original_name',
        'message',
    ];

    protected $casts = [
        'dob' => 'date',
        'current_ctc' => 'decimal:2',
        'expected_ctc' => 'decimal:2',
    ];
}
