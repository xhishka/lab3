@extends('layouts.app')

@section('title', 'Редактирование: ' . $turtle->title)

@section('content')
  <h1 class="h3 mb-4">Редактирование: {{ $turtle->title }}</h1>
  <div class="card"><div class="card-body">
    @include('turtles._form')
  </div></div>
@endsection
