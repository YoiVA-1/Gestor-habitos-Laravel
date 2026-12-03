<?php

namespace App\Http\Controllers;

use App\Models\Habit;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
{
    return view('dashboard', [
        'tasks' => auth()->user()->tasks()->latest()->get(),
        'habits' => auth()->user()->habits()->latest()->get(),
    ]);
}

public function store(Request $request)
{
    $data = $request->validate([
        'title' => 'required|string|max:255',
        'priority' => 'required|in:alta,media,baja',
        'due_date' => 'nullable|date',
    ]);

    auth()->user()->tasks()->create($data);

    return back();
}

public function generateRecommended(Request $request)
{
    $request->validate(['category' => 'required|in:estudio,salud,productividad,hogar']);

    $presets = [
        'estudio' => [
            ['title' => 'Repasar apuntes del día (25 min)', 'priority' => 'alta', 'days' => 0],
            ['title' => 'Hacer resumen o mapa mental del tema', 'priority' => 'media', 'days' => 1],
            ['title' => 'Resolver 3 ejercicios prácticos', 'priority' => 'media', 'days' => 2],
        ],
        'salud' => [
            ['title' => 'Tomar 2 litros de agua hoy', 'priority' => 'alta', 'days' => 0],
            ['title' => 'Caminar o entrenar 30 minutos', 'priority' => 'media', 'days' => 0],
            ['title' => 'Preparar comida saludable para mañana', 'priority' => 'baja', 'days' => 1],
        ],
        'productividad' => [
            ['title' => 'Definir las 3 prioridades del día', 'priority' => 'alta', 'days' => 0],
            ['title' => 'Limpiar bandeja de entrada / notificaciones', 'priority' => 'baja', 'days' => 1],
            ['title' => 'Bloque de 45 min sin distracciones', 'priority' => 'alta', 'days' => 0],
        ],
        'hogar' => [
            ['title' => 'Ordenar escritorio y espacio de trabajo', 'priority' => 'media', 'days' => 0],
            ['title' => 'Revisar lista de compras de la semana', 'priority' => 'baja', 'days' => 2],
            ['title' => 'Lavar y doblar ropa pendiente', 'priority' => 'media', 'days' => 1],
        ],
    ];

    foreach ($presets[$request->category] as $item) {
        auth()->user()->tasks()->create([
            'title' => $item['title'],
            'priority' => $item['priority'],
            'due_date' => now()->addDays($item['days'])->toDateString(),
        ]);
    }

    return back();
}

public function toggle(Task $task)
{
    abort_if($task->user_id !== auth()->id(), 403);
    $task->update(['is_completed' => ! $task->is_completed]);

    return back();
}

public function destroy(Task $task)
{
    abort_if($task->user_id !== auth()->id(), 403);
    $task->delete();

    return back();
}
}