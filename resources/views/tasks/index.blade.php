@extends('layout')

@section('content')



<div class="">
    <a href="{{ route('tasks.create') }}" class="btn btn-soft-success">créer une nouvelle tâche</a><br><br>

    <h2>Liste des tâches</h2>

    <table border="1" cellpadding="10" cellspacing="0">
        <thead></thead>
            <tr><th>ID</th>
                <th>Nom de la tâche</th>
                <th>Date de la tâche</th>
                <th>Statut</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($tasks as $task)
            <tr>
                <td>{{ $task->id }}</td>
                <td>{{ $task->nom_tache }}</td>
                <td>{{ $task->date_de_la_tache }}</td>
                <td>{{ $task->statut ? 'Terminée' : 'En cours' }}</td>
                <td>
                    <a href="{{ route('tasks.show', $task) }}" class="btn btn-outline-info">Details</a>
                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-outline-warning">Modifier</a>
                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Supprimer ?')" class="btn btn-outline-danger">Supprimer</button>
                    </form>
            </tr>
            @endforeach
        </tbody>
    </table><br>
{{-- 
    {{ $task->nom_tache }} - {{ $task->date_de_la_tache }} - {{ $task->statut }} --}}
     <a href="{{ route('tasks.index') }}" class="btn btn-soft-info">Retour à l'accueil</a>
</div>
@endsection


