<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(
            Todo::latest()->get()
        );
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'text' => ['required', 'string', 'max:255'],
        ]);

        $todo = Todo::create([
            'text' => $data['text'],
            'done' => false,
        ]);

        return response()->json($todo, 201);
    }

    public function update(Request $request, Todo $todo): JsonResponse
    {
        $data = $request->validate([
            'done' => ['required', 'boolean'],
        ]);

        $todo->update($data);

        return response()->json($todo);
    }

    public function destroy(Todo $todo): JsonResponse
    {
        $todo->delete();

        return response()->json(['deleted' => true]);
    }

    public function clearCompleted(): JsonResponse
    {
        Todo::where('done', true)->delete();

        return response()->json(['deleted' => true]);
    }
}
