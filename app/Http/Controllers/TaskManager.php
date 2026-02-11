<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tasks;

class TaskManager extends Controller
{

    function listTasks(){
        $tasks = Tasks::where("user_id", auth()->user()->id)->where("status", "pending")->paginate(3);
        return view("welcome", compact("tasks"));
    }

    function addTask(){
        return view("tasks.add");
    }

    function addTaskPost(Request $request){
        $request->validate([
            "title" => "required",
            "description" => "required",
            "deadline" => "required",
        ]);
        $task = new Tasks();
        $task->title = $request->title;
        $task->description = $request->description;
        $task->deadline = $request->deadline;
        $task->user_id = auth()->user()->id;
        if($task->save()){
            return redirect(route("home"))->with("success", "Task added successfully.");
        }

        return redirect(route("tasks.add"))->with("error", "Failed to add task. Please try again.");
        
    }

    function updateTaskStatus($id){
        if(Tasks::where("user_id", auth()->user()->id)->where("id", $id)->update([
            "status" => "completed"
        ])){
            return redirect(route("home"))->with("success", "Task marked as completed.");
        }
        return redirect(route("home"))->with("error", "Failed to update task status. Please try again.");
    }

    function deleteTask($id){
        if(Tasks::where("user_id", auth()->user()->id)->where("id", $id)->delete()){
            return redirect(route("home"))->with("success", "Task deleted successfully.");
        }
        return redirect(route("home"))->with("error", "Failed to delete task. Please try again.");
    }
}
