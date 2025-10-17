@extends('layouts.master')
@section('content')
    <div>
        <h1>Liste des mangas </h1>
        <link rel="stylesheet" href="{{ asset('assets/css/mangas.css') }}">
    </div>
    <table class="table table-bordered table-striped ">
        <thead>
        <tr>
            <th>Couverture </th>
            <th>Titre </th>
            <th>Genre </th>
            <th>Dessinateur </th>
            <th>Scénariste </th>
            <th>Prix </th>
            <th>🖍 </th>
            <th>🗑 </th>
        </tr>
        </thead>
        @foreach($mangas as $manga)
            <tr>
                <td>
                    <img class="img-thumbnail" src="{{ url('assets/images/' . $manga->couverture) }}">
                </td>
                <td>{{ $manga->titre }}</td>
                <td>{{ $manga->lib_genre}}</td>
                <td>{{ $manga->nom_dessinateur}}</td>
                <td>{{ $manga->nom_scenariste}}</td>
                <td>{{ $manga->prix }} €</td>
                <td>🖍</td>
                <td>🗑</td>
            </tr>
        @endforeach



    </table>
@endsection
