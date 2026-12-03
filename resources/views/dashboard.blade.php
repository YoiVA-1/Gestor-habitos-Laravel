<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestor de Tareas y Hábitos</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen py-10 px-4">
    <div class="max-w-5xl mx-auto">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-3xl font-bold">Gestor de Tareas y Hábitos</h1>
        <p class="text-sm text-slate-500">Hola, {{ auth()->user()->name }}</p>
    </div>
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="text-sm px-4 py-2 rounded-lg bg-slate-200 hover:bg-slate-300">Cerrar sesión</button>
    </form>
</div>

<!-- Autogenerador de tareas recomendadas -->
<div class="bg-white p-4 rounded-xl shadow-sm mb-8 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h3 class="font-semibold">Autogenerador de tareas recomendadas</h3>
        <p class="text-xs text-slate-500">Elige un área y crea 3 tareas sugeridas al instante.</p>
    </div>
    <form action="{{ route('tasks.recommended') }}" method="POST" class="flex gap-2">
        @csrf
        <select name="category" class="border rounded-lg px-3 py-2 text-sm">
            <option value="productividad">Productividad</option>
            <option value="estudio">Estudio</option>
            <option value="salud">Salud y bienestar</option>
            <option value="hogar">Hogar y orden</option>
        </select>
        <button class="bg-amber-500 text-white text-sm px-4 py-2 rounded-lg hover:bg-amber-600">
            Generar tareas
        </button>
    </form>
</div>

        <div class="grid md:grid-cols-2 gap-8">
            <!-- Columna de Tareas -->
            <section class="bg-white p-6 rounded-xl shadow-sm">
                <h2 class="text-xl font-semibold mb-4">Tareas pendientes</h2>

                <form action="{{ route('tasks.store') }}" method="POST" class="space-y-3 mb-6">
                    @csrf
                    <input type="text" name="title" placeholder="Nueva tarea..." required
                            class="w-full border rounded-lg px-3 py-2">
                    <div class="flex gap-2">
                        <select name="priority" class="border rounded-lg px-3 py-2 flex-1">
                            <option value="alta">Prioridad alta</option>
                            <option value="media" selected>Prioridad media</option>
                            <option value="baja">Prioridad baja</option>
                        </select>
                        <input type="date" name="due_date" class="border rounded-lg px-3 py-2">
                    </div>
                    <button class="w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700">
                        Agregar tarea
                    </button>
                </form>

                <ul class="space-y-3">
                    @forelse($tasks as $task)
                        <li class="flex items-center justify-between border rounded-lg p-3">
                            <div>
                                <p class="{{ $task->is_completed ? 'line-through text-slate-400' : 'font-medium' }}">
                                    {{ $task->title }}
                                </p>
                                <span class="text-xs text-slate-500">
                                    {{ ucfirst($task->priority) }}
                                    @if($task->due_date) · Vence {{ $task->due_date->format('d/m/Y') }} @endif
                                </span>
                            </div>
                            <div class="flex gap-2">
                                <form action="{{ route('tasks.toggle', $task) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button class="text-xs px-2 py-1 rounded bg-emerald-100 text-emerald-700">
                                        {{ $task->is_completed ? 'Reabrir' : 'Completar' }}
                                    </button>
                                </form>
                                <form action="{{ route('tasks.destroy', $task) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button class="text-xs px-2 py-1 rounded bg-rose-100 text-rose-700">Eliminar</button>
                                </form>
                            </div>
                        </li>
                    @empty
                        <p class="text-sm text-slate-400">No hay tareas registradas.</p>
                    @endforelse
                </ul>
            </section>

            <!-- Columna de Hábitos -->
            <section class="bg-white p-6 rounded-xl shadow-sm">
                <h2 class="text-xl font-semibold mb-4">Hábitos</h2>

                <form action="{{ route('habits.store') }}" method="POST" class="space-y-3 mb-6">
                    @csrf
                    <input type="text" name="name" placeholder="Ej. Leer 20 minutos..." required
                            class="w-full border rounded-lg px-3 py-2">
                    <select name="frequency" class="w-full border rounded-lg px-3 py-2">
                        <option value="diario">Diario</option>
                        <option value="semanal">Semanal</option>
                    </select>
                    <button class="w-full bg-teal-600 text-white py-2 rounded-lg hover:bg-teal-700">
                        Agregar hábito
                    </button>
                </form>

                <ul class="space-y-3">
                    @forelse($habits as $habit)
                        @php $doneToday = $habit->last_completed_at?->isToday(); @endphp
                        <li class="flex items-center justify-between border rounded-lg p-3">
                            <div>
                                <p class="font-medium">{{ $habit->name }}</p>
                                <span class="text-xs text-slate-500">
                                    {{ ucfirst($habit->frequency) }} · Racha: {{ $habit->streak }} días
                                </span>
                            </div>
                            <div class="flex gap-2">
                                <form action="{{ route('habits.checkIn', $habit) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button {{ $doneToday ? 'disabled' : '' }}
                                            class="text-xs px-2 py-1 rounded {{ $doneToday ? 'bg-slate-200 text-slate-500' : 'bg-teal-100 text-teal-700' }}">
                                        {{ $doneToday ? 'Hecho hoy' : '+1 día' }}
                                    </button>
                                </form>
                                <form action="{{ route('habits.destroy', $habit) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button class="text-xs px-2 py-1 rounded bg-rose-100 text-rose-700">Eliminar</button>
                                </form>
                            </div>
                        </li>
                    @empty
                        <p class="text-sm text-slate-400">No hay hábitos registrados.</p>
                    @endforelse
                </ul>
            </section>
        </div>
    </div>
</body>
</html>