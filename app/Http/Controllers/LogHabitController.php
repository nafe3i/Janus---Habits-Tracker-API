<?php

namespace App\Http\Controllers;

use App\Models\Habit;
use App\Models\logHabit;
use App\Services\HabitLogsServices;
use Auth;
use Illuminate\Http\Request;

class LogHabitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, $id)
    {
        // $user_id = $request->user()->id;
        // $habit = Habit::where('user_id', $user_id)->where('id', $id)->firstOrFail();
        $habit = $request->user()->habits()->find($id);
        if (!$habit) {
            return response()->json([
                "success" => false,
                "message" => "Habit not found for this user"
            ], 404);
        }
        $logs = $habit->logs()->orderBy('completed_at', 'desc')->get();
        if ($logs->isEmpty()) {
            return response()->json([
                "success" => true,
                "data" => [],
                "message" => "No logs found for this habit"
            ], 200);
        }
        return response()->json($data = ["habit" => $logs, "message" => "les logs e cette habit", "succes" => true]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

    }

    /**
     * Store a newly created resource in storage.
     * $request->has('is_active'), function ($query) use ($request) {
     * $query->
     * //verifier si il a parems dans url
     * where('is_active', $request->input('is_active'));//compare la valeur qui passe avec db
     */
    public function store(Request $request, $id)
    {
        $request->validate([
            "completed_at" => "nullable|date|before_or_equal:today",
            "note" => "nullable|string"
        ]);
        $habit = Habit::where('user_id', $request->user()->id)->findOrFail($id);

        // $date = now()->toDateString();
        $date = $request->input('completed_at', now()->toDateString());
        if (!$habit->is_active) {
            return response()->json([
                "success" => false,
                "message" => "Habit is inactive"
            ], 403);
        }
        $exist = $habit->logs()
            ->whereDate('completed_at', $date)
            ->exists();

        if ($exist) {
            return response()->json([
                "success" => false,
                "message" => "Habit already logged for this date"
            ], 409);
        }

        $log = $habit->logs()->create([
            "completed_at" => $date,
            "note" => $request->note
        ]);

        return response()->json([
            "success" => true,
            "data" => $log
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function showStatic(Request $request, $id, HabitLogsServices $habitLogsServices)
    {
        $user = $request->user();
        $habit = $user->habits()->find($id);

        if (!$habit) {
            return response()->json(
                [
                    "success" => false,
                    "data" => [],
                    "message" => "Cette habitude n'existe pas."
                ],
                404
            );
        }

        return response()->json(
            [
                "success" => true,
                "data" => [
                    'streak' => $habitLogsServices->habitStreak($habit),
                    'longest_streak' => $habitLogsServices->habitLongestStreak($habit),
                    'complation_total' => $habitLogsServices->habitComplitionTotal($habit),
                    'complation_rate_thisMounth' => $habitLogsServices->habitComplitionRateInMounth($habit)
                ],
                "message" => "L'histoque d'habitude."
            ],
            201
        );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(logHabit $logHabit)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, logHabit $logHabit)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id, $logid)
    {
        // $user = $request->user();
        // if (Auth::user() !== $user) {
        //     return response()->json($data = ["message" => "the user logge hav no habit like this"], 400);
        // }
        $habit = $request->user()
            ->habits()
            ->find($id);
        if (!$habit) {
            return response()->json([
                "success" => false,
                "message" => "Habit not found for this user"
            ], 404);
        }

        $log = $habit->logs()
            ->where('id', $logid)
            ->first();

        if (!$log) {
            return response()->json([
                "success" => false,
                "message" => "Log not found for this habit"
            ], 404);
        }

        $log->delete();

        return response()->json([
            "success" => true,
            "message" => "Log deleted successfully"
        ], 200);
    }
}
