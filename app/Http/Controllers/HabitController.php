<?php

namespace App\Http\Controllers;

use App\Models\Habit;
use Illuminate\Http\Request;

class HabitController extends Controller
{
    public function store(Request $request)
{
    $data = $request->validate([
        'name' => 'required|string|max:255',
        'frequency' => 'required|in:diario,semanal',
    ]);

    auth()->user()->habits()->create($data);

    return back();
}

public function checkIn(Habit $habit)
{
    abort_if($habit->user_id !== auth()->id(), 403);

    if (! $habit->last_completed_at?->isToday()) {
        $habit->increment('streak');
        $habit->update(['last_completed_at' => now()->toDateString()]);
    }

    return back();
}

public function destroy(Habit $habit)
{
    abort_if($habit->user_id !== auth()->id(), 403);
    $habit->delete();

    return back();
}
}