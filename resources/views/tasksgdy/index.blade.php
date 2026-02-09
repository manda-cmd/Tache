<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Liste des tâches</title>
</head>
<body>
    <h1>Liste des tâches</h1>
    <p><a href="{{ route('tasks.create') }}">Créer une tâche</a> | <a href="{{ route('home') }}">Accueil</a></p>

    @if($tasks->isEmpty())
        <p>Aucune tâche.</p>
    @else
        <table border="1" cellpadding="6">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Date</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tasks as $task)
                <tr>
                    <td>{{ $task->id }}</td>
                    <td>{{ $task->nom_tache }}</td>
                    <td>{{ $task->date_de_la_tache }}</td>
                    <td>{{ $task->statut }}</td>
                    <td>
                        <a href="{{ route('tasks.show', $task) }}">Voir</a>
                        <a href="{{ route('tasks.edit', $task) }}">Éditer</a>
                        <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Supprimer ?')">Supprimer</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif

</body>
</html>
