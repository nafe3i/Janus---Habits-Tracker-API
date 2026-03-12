<?php

namespace App\Services;

use App\Models\Habit;
use App\Models\logHabit;
use Carbon\Carbon;

class HabitLogsServices
{
    // public function createHabitLogs(array $data)
    // {
    //     return logHabit::create($data);
    // }

    // public function isDonneToday($id)
    // {
    //     $habit = Habit::find($id);
    //     return $habit->logs()->where('logged_at', today())->exists();
    // }

    public function habitStreak($habit)
    {
        $dates = $habit->logs()->orderBy('logged_at', 'desc')->pluck('logged_at')->map(fn($date) => Carbon::parse($date)->toDateString());

        $streak = 0;
        $previousDay = Carbon::today();

        foreach ($dates as $date) {
            if ($date === $previousDay->toDateString()) {
                $streak++;
                $previousDay->subDay();
            } else {
                break;
            }
        }
        return $streak;
    }

    public function habitLongestStreak($habit)
    {
        $dates = $habit->logs()->orderBy('logged_at', 'desc')->pluck('logged_at')->map(fn($date) => Carbon::parse($date)->toDateString());

        $streak = 0;
        $longest_streack = 0;
        $previousDay = Carbon::today();

        foreach ($dates as $date) {
            if ($date === $previousDay->toDateString()) {
                $streak++;
                $previousDay->subDay();
            } else {
                if ($streak > $longest_streack) {
                    $longest_streack = $streak;
                }
                $streak = 1;
            }
        }

        if ($streak > $longest_streack) {
            $longest_streack = $streak;
        }

        return $longest_streack;
    }

    public function habitComplitionTotal($habit)
    {
        return $habit->logs()->count();
    }

    public function habitComplitionRateInMounth($habit)
    {
        $logsCount = $habit->logs()->whereMonth('logged_at', Carbon::now()->month)->whereYear('logged_at', Carbon::now()->year)->count();

        $complitionRate = round(($logsCount / Carbon::now()->day) * 100);

        return $complitionRate . "%";
    }

    public function totalHabit($user)
    {
        return $user->habits()->count();
    }

    public function totalActiveHabit($user)
    {
        return $user->habits()->where('is_Active', true)->count();
    }

    public function completedTodayHabit($user)
    {
        $habits = $user->habits()->whereHas('logs', function ($query) {
            $query->whereDate('logged_at', Carbon::today());
        })->get();

        return $habits;
    }
}