<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Éditer la tâche</title>
</head>
<body>
    <h1>Éditer la tâche</h1>
    <form action="{{ route('tasks.update', $task) }}" method="POST">
        @csrf
        @method('PUT')
        <div>
            <label>Nom de la tâche</label>
            <input type="text" name="nom_tache" value="{{ old('nom_tache', $task->nom_tache) }}" required>
        </div>
        <div>
            <label>Date</label>
            <input type="date" name="date_de_la_tache" value="{{ old('date_de_la_tache', $task->date_de_la_tache) }}" required>
        </div>
        <div>
            <label>Statut</label>
            <select name="statut">
                <option value="à faire" {{ (old('statut', $task->statut) == 'à faire') ? 'selected' : '' }}>à faire</option>
                <option value="en cours" {{ (old('statut', $task->statut) == 'en cours') ? 'selected' : '' }}>en cours</option>
                <option value="terminé" {{ (old('statut', $task->statut) == 'terminé') ? 'selected' : '' }}>terminé</option>
            </select>
        </div>
        <button type="submit">Mettre à jour</button>
    </form>
    <p><a href="{{ route('tasks.index') }}">Retour</a></p>
</body>
</html>
