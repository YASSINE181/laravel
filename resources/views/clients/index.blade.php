<!DOCTYPE html>
<html>
<head>
    <title>Liste des Clients</title>
</head>
<body>

<h1>Liste des Clients</h1>

<a href="{{ route('clients.create') }}">➕ Ajouter Client</a>

<br><br>

@foreach($clients as $client)
    <div>
        <p>Nom : {{ $client->nom }}</p>
        <p>Email : {{ $client->email }}</p>
        <p>Téléphone : {{ $client->telephone }}</p>

        <a href="{{ route('clients.edit', $client->id) }}">✏️ Modifier</a>

        <form action="{{ route('clients.destroy', $client->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit">🗑️ Supprimer</button>
        </form>

        <hr>
    </div>
@endforeach

</body>
</html>