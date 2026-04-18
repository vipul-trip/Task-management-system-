<?php

namespace App\Http\Controllers;

use Redirect,Auth,Validator;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Task;
use App\Models\TaskNote;
use App\Models\taskUpdateHistory;
use Carbon\Carbon;

 
class TaskController extends Controller
{

    public function viewTaskList(Request $request)
    {
        $tasks = Auth::user()->type=='admin' ?  Task::all() : Task::where('assign_to',Auth::user()->id)->get();
        return view('task.viewTaskList',compact('tasks'));
    }

    public function viewTask($task_id)
    {
        $users=User::where('type','user')->get();
        $task=Task::find($task_id);
        if($task)
        {
            return view('task.viewTask',compact('task','users'));
        }
        else
        {
            return Redirect::back()->with('error','User not found.');

        }
    }


    public function addTask(Request $request)
    {
        if (Auth::user()->type=='admin')
        {
            $users=User::where('type','user')->get();
            return view('task.addTask',compact('users'));
        }
        return Redirect::back()->with('error','Sorry! You are not authorized for this operation.');

    }

    public function saveTask(Request $request)
    {

        $request->validate([
            'title'=>'required|min:10',
            'priority'=>'required',
            'type'=>'required',
            'due_date'=>'required',
        ]); 
        $task = new Task;
        $task->title = $request->title;
        $task->description = $request->description;
        $task->priority = in_array($request->priority,["low","medium","high"]) ? $request->priority : "medium" ;
        $task->type = $request->type;
        $task->assign_to = $request->assign_to;
        $task->assigned_date = $request->assign_to ? Carbon::now()->format('Y-m-d') : NULL;
        $task->due_date = $request->due_date;

        $task->save();

        return Redirect::route('viewTaskList')->with('success','Task added successfully');
    }

    public function deleteTask($task_id)
    {
        if(Auth::user()->type=='admin')
        {
            $task=Task::find($task_id);
            if($task)
            {
                $task->delete();
                return Redirect::route('viewTaskList')->with('success','Task deleted successfully');

            }
            else
            {
                return Redirect::route('viewTaskList')->with('error','Task not found.');

            }
        }
        else
        {
            return Redirect::route('viewTaskList')->with('error','Sorry! You are not authorized for this operation.');

        }

    }

    public function editTask($task_id)
    {
        if(Auth::user()->type=='admin')
        {
            $users=User::where('type','user')->get();
            $task=Task::find($task_id);
            if($task)
            {
                return view('task.editTask',compact('task','users'));
            }
            else
            {
                return Redirect::back()->with('error','User not found.');

            }
        }
        else
        {
            return Redirect::back()->with('error','Sorry! You are not authorized for this operation.');

        }

    }

    public function updateTask(Request $request)
    {
        if(Auth::user()->type=='admin')
        {
            $request->validate([
                'title'=>'required|min:10',
                'priority'=>'required',
                
                'type'=>'required',
                'due_date'=>'required',
            ]); 

            $taskdata = $request->only('title','priority','type','assign_to','description','due_date');

            if ($request->due_date) 
            {

            }
            Task::where('id',$request->task_id)->update($taskdata);

            return Redirect::route('viewTaskList')->with('success','Task updated successfully.');
        }
        else
        {
            return Redirect::back()->with('error','Sorry! You are not authorized for this operation.');

        }
    }

    public function updateAssignee(Request $request)
    {
        if(Auth::user()->type=='admin') 
        {
            $validator=Validator::make(['assigned_to'=>$request->assign_to],['assigned_to'=>'required']);
            if($validator->fails())
            {
                return response()->json(['success' =>false,'message'=>'Assigned user filed is require']);

            }
            $taskdata = $request->only('assign_to');
            $task = Task::Find($request->task_id);
            $old_assignee = $task->assign_to;
            Task::where('id',$request->task_id)->update($taskdata);
            $taskupdate = new taskUpdateHistory;
            $taskupdate->task_id = $task->id;
            $taskupdate->field_name = 'Assign To';
            $taskupdate->old_value = $old_assignee;
            $taskupdate->new_value = $request->assign_to;
            $taskupdate->created_by = Auth::user()->id;
            $taskupdate->save();

            $assign_to=User::find($request->assign_to)->name;
            return response()->json(['success' =>true,'message'=>'Assigned user changed successfully','assign_to'=>$assign_to]);

        }
        else
        {
            return Redirect::back()->with('error','Sorry! You are not authorized for this operation.');

        }
    }

    public function updateDueDate(Request $request)
    {
        $validator=Validator::make(['due_date'=>$request->due_date],['due_date'=>'required']);
        if($validator->fails())
        {
            return response()->json(['success' =>false,'message'=>'Due Date filed is require']);

        }
        $due_date=Carbon::parse($request->due_date)->format('Y-m-d');
        $task = Task::Find($request->task_id);
        $old_date = $task->due_date;
        Task::where('id',$request->task_id)->update(['due_date'=> $due_date]);

        $taskupdate = new taskUpdateHistory;
        $taskupdate->task_id = $task->id;
        $taskupdate->field_name = 'Due Date';
        $taskupdate->old_value = $old_date;
        $taskupdate->new_value = $request->due_date;
        $taskupdate->created_by = Auth::user()->id;
        $taskupdate->save();


        $due_date=Task::find($request->due_date);
        return response()->json(['success' =>true,'message'=>'Due Date changed successfully','due_date'=>$request->due_date]);

    }

    public function updateAssignDate(Request $request)
    {
        $validator=Validator::make(['assigned_date'=>$request->assigned_date],['assigned_date'=>'required']);
        if($validator->fails())
        {
            return response()->json(['success' =>false,'message'=>'Assigned Date filed is require']);

        }
        $assigned_date=Carbon::parse($request->assigned_date)->format('Y-m-d');
        $task = Task::Find($request->task_id);
        $old_date = $task->assigned_date;
        Task::where('id',$request->task_id)->update(['assigned_date'=> $assigned_date]);

        $taskupdate = new taskUpdateHistory;
        $taskupdate->task_id = $task->id;
        $taskupdate->field_name = 'Assigned Date';
        $taskupdate->old_value = $old_date;
        $taskupdate->new_value = $request->assigned_date;
        $taskupdate->created_by = Auth::user()->id;
        $taskupdate->save();

        $assigned_date=Task::find($request->assigned_date);
        return response()->json(['success' =>true,'message'=>'Assigned Date changed successfully','assigned_date'=>$request->assigned_date]);
    }

    public function taskUpdateHistory($task_id)
    {
        $task = Task::Find($task_id);
        return view('task.taskUpdateHistory',compact('task'));
    }

    public function saveTaskNote(Request $request)
    {  
        $request->validate([
            'notes'=>'required|min:30',
        ]);
        

        $note = new TaskNote;
        $note->task_id = $request->task_id;
        $note->status = $request->status;   // working
        $note->notes = $request->notes;
        $note->created_by = Auth::user()->id;

        $note->save();
        $state = $request->status;
        $task = Task::Find($request->task_id);
        $old_status = $task->state;
        Task::where('id', $request->task_id)->update(['state' => $state]);

        $taskupdate = new taskUpdateHistory;
        $taskupdate->task_id = $task->id;
        $taskupdate->field_name = 'Task Status';
        $taskupdate->old_value = $old_status;
        $taskupdate->new_value = $request->status;
        $taskupdate->created_by = Auth::user()->id;
        $taskupdate->save();

        return Redirect::back()->with('success','Note added successfully');

    }

}
