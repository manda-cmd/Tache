<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Créer une tâche</title>
</head>
<body>
    <h1>Créer une tâche</h1>
    <form action="{{ route('tasks.store') }}" method="POST">
        @csrf
        <div>
            <label>Nom de la tâche</label>
            <input type="text" name="nom_tache" value="{{ old('nom_tache') }}" required>
        </div>
        <div>
            <label>Date</label>
            <input type="date" name="date_de_la_tache" value="{{ old('date_de_la_tache') }}" required>
        </div>
        <div>
            <label>Statut</label>
            <select name="statut">
                <option value="à faire">à faire</option>
                <option value="en cours">en cours</option>
                <option value="terminé">terminé</option>
            </select>
        </div>
        <button type="submit">Enregistrer</button>
    </form>
    <p><a href="{{ route('tasks.index') }}">Retour</a></p>
</body>
</html>
