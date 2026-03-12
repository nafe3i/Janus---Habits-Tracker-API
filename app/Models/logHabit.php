<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class logHabit extends Model
{
    protected $fillable = ['completed_at', 'note', 'habit_id'];

    public function habit()
    {
        return $this->belongsTo(Habit::class);
    }
}
