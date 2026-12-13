<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    protected $fillable = [
        'user_id',
        'teacher_code',
        'full_name',
        'date_of_birth',
        'gender',
        'phone',
        'address',
        'employment_date',
        'resignation_date'
    ];

    public function user(): BelongsTo
    {
        return $this->BelongsTo(User::class);
    }
}
