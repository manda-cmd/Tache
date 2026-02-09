@extends('layout')

@section('content')


<form action="{{ route('tasks.update', $task) }}" method="POST" class="row g-3">
    @csrf
@method('PUT')  
<div class="col-md-6">
    <label for="nom_tache" class="form-label">le nom de votre tâche</label>
    <input type="text" class="form-control" name="nom_tache" id="nom_tache" value="{{  $task->nom_tache  }}">
  </div>
  <div class="col-md-6">
    <label for="date_de_la_tache" class="form-label">Date de la tâche</label>
    <input type="date" class="form-control" name="date_de_la_tache" id="date_de_la_tache" value="{{ $task->date_de_la_tache }}">
  </div>
  <div class="col-12">
    <label for="statut" class="form-label" aria-valuemax="{{ $task->statut }}">Statut</label>
     <input type="checkbox" name="statut" value="1">
  </div>
  <div class="col-12">
    <button type="submit" class="btn btn-outline-primary">Enregistrer les modification</button>
  </div>
</form>


@endsection