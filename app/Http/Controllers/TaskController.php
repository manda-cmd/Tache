<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\User;

class TaskController extends Controller
{
    //
    // public function login(){
    //     return view('User.login');
    // }


    // public function uregister(Request $request){
    //     // $inputs  = $request->all();

    //     // User::create([
    //     //   'name'=> $inputs['name'],
    //     //   'email'=> $inputs['email'],
    //     //   'password'=> bcrypt( $inputs['password']),
    //     //      ]);

    //          return view('User.register');
    // }

    
public function index()
{
  
        $tasks = Task::all();
        return view('tasks.index',compact('tasks'));
    
}

public function create()
{
   return view('tasks.create');
}

public function store(Request $request){
   
         $inputs  = $request->all();

    Task::create([
      'nom_tache'=> $inputs['nom_tache'],
      'date_de_la_tache'=> $inputs['date_de_la_tache'],
      'statut'=> $inputs['statut'] ?? null,
      'user_id'=> auth()->id(),
         ]);

         return to_route('tasks.create');
}


public function show(Task $task){
    return view('tasks.show',compact('task'));
}


public function update(Request $request, Task $task){
 $inputs  = $request->all();

 $task->update([
      'nom_tache'=> $inputs['nom_tache'],
      'date_de_la_tache'=> $inputs['date_de_la_tache'],
      'statut'=> $inputs['statut'],
 ]);

 return to_route('tasks.index', compact('task'));
}


public function edit(Task $task){
    return view('tasks.edit',compact('task'));

}


public function destroy(Task $task){

$task->delete();

return to_route('tasks.index');
}


}




