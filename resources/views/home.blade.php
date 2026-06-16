@extends("layouts.app")

@section("content")
    <h1>Bienvenue à la Fab</h1>
    <p>Notre première vue Laravel avec tous nos beaux membres : </p>

    <ul>
        @foreach ($prenoms as $id => $prenom)
        <li>
            <a href="/prenom/{{ $id }}">{{ $prenom }}</a>
        </li>
        @endforeach
    </ul>
@endsection