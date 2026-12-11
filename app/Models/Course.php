<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Course extends Model
{
    public function user()
{
    return $this->belongsTo(User::class);
}
   protected $fillable = [
    'name',
    'description',
    'duration',
    'fee',
    'difficulty',
    'is_active',
    'user_id',
];

    protected function casts(): array
    {
        return [
            'fee' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }
}