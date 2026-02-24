<!DOCTYPE html>
<html>
<head>
    <title>Annuaire d'Urgence Sénégal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h1 class="text-danger">🚨 Annuaire d'Urgence Sénégal</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('contacts.create') }}" class="btn btn-primary mb-3">+ Ajouter un numéro</a>

    {{-- Recherche par catégorie --}}
    <div class="row">
        @foreach($contacts as $contact)
        <div class="col-md-4 mb-3">
            <div class="card border-danger">
                <div class="card-body">
                    <h5 class="card-title">{{ $contact->nom }}</h5>
                    <h3 class="text-danger">📞 {{ $contact->numero }}</h3>
                    <span class="badge bg-warning text-dark">{{ $contact->categorie }}</span>
                    <p class="mt-2">{{ $contact->description }}</p>
                    <form action="{{ route('contacts.destroy', $contact->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Supprimer</button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
</body>
</html>