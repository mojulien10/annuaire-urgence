<!DOCTYPE html>
<html>
<head>
    <title>Ajouter un contact</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Ajouter un numéro d'urgence</h2>
    <form action="{{ route('contacts.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nom du service</label>
            <input type="text" name="nom" class="form-control" placeholder="ex: Police Nationale" required>
        </div>
        <div class="mb-3">
            <label>Numéro</label>
            <input type="text" name="numero" class="form-control" placeholder="ex: 17" required>
        </div>
        <div class="mb-3">
            <label>Catégorie</label>
            <select name="categorie" class="form-control">
                <option>Sécurité</option>
                <option>Santé</option>
                <option>Incendie</option>
                <option>Autre</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="3"></textarea>
        </div>
        <button type="submit" class="btn btn-success">Enregistrer</button>
        <a href="{{ route('contacts.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
</body>
</html>