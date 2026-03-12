<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use function Symfony\Component\String\u;

use App\Models\Task;
class TaskController extends Controller
{
    public function index()
    {
        return response()->json(Task::latest()->get());
    }

    public function store(Request $request)
    {
        $task = Task::create(['title'=>$request->title]);
        return response()->json($task);
    }

    public function destroy($id)
    {
        Task::destroy($id);
        return response()->json(['success'=>true]);
    }
}

