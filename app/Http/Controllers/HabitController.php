<?php

namespace App\Http\Controllers;

use App\Models\Habit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class HabitController extends Controller
{
    public function index(Request $request)
    {
        $user_id = $request->user()->id;
        // $user = $request->user();
        // $habits = $user->habits;
        $habits = Habit::where('user_id', $user_id)
            ->when($request->has('is_active'), function ($query) use ($request) {
                $query->
                    //verifier si il a parems dans url
                    where('is_active', $request->input('is_active'));//compare la valeur qui passe avec db
            })->get();
        return response()->json([
            "success" => true,
            "data" => $habits,
            "message" => "Liste des habitudes"
        ]);
    }

    public function store(Request $request)
    {
        $validet = $request->validate([
            'title' => 'required|max:100',
            'description' => 'nullable|string',
            'frequency' => 'required|in:daily,weekly,monthly',
            'target_days' => 'required|integer|min:1',
            'color' => 'nullable|string',
            'is_active' => 'boolean'
        ]);
        $user = $request->user();// $request['user_id'] =
        $create_habit = $user->habits()->create($validet);
        // $create_habit = Habit::create($validet);
        return response()->json([
            "success" => true,
            "data" => $create_habit,
            "message" => "Habitude créée"
        ], 201);
    }
    public function show(Request $request, $id)// ; Habit $habit
    {
        $user_id = $request->user()->id;
        $habit = Habit::findOrFail('id', $id)
            ->where('user_id', $user_id)
            ->firstOrFail();
        return response()->json([
            "success" => true,
            "data" => $habit,
            "message" => "Habitude trouvée"
        ]);
        // $user = $request->user();
        // $habit = $user->habits()->find($id);
        // if (!$habit) {
        //     return response()->json(
        //         [
        //             'message' => 'habit not allow to user logged'
        //         ],
        //         401
        //     );
        // }

        // if ($habit->user_id == Auth::id()) {
        //     return response()->json(['data' => $habit, 'message' => 'succes'], 200);
        // }return response()->json(['message'=>'fald']);
    }

    public function update(Request $request, $id)
    {
        $validet = $request->validate([
            'title' => 'string|max:100',
            'description' => 'nullable|string',
            'frequency' => 'in:daily,weekly,monthly',
            'target_days' => 'integer|min:1',
            'color' => 'nullable|string',
            'is_active' => 'boolean'
        ]);
        $update_habit = Habit::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->update($validet);
        return response()->json([
            "success" => true,
            "data" => $update_habit,
            "message" => "Habitude mise à jour"
        ]);
    }
    public function delete(Request $request, $id)
    {
        $delete_habit = Habit::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->firstOrNew()
            ->delete();
        return response()->json([
            "success" => true,
            "message" => "Habitude supprimée"
        ]);
    }
}
