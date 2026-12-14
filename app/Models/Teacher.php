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

    public function insert($user_id = '', $user_name = '', $params = [])
    {
        if (empty($user_id)) {
            return false;
        }

        $teacher = Teacher::create([
            'user_id' => $user_id,
            'teacher_code' => $params['teacher_code'],
            'full_name' => $user_name,
            'date_of_birth' => $params['date_of_birth'],
            'gender' => $params['gender'],
            'address' => $params['address'],
            'phone' => $params['phone'],
            'employment_date' => $params['employment_date'],
        ]);

        return $teacher;
    }
}
