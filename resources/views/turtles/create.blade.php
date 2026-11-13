@extends('layouts.app')

@section('title', 'Добавить черепаху')

@section('content')
  <h1 class="h3 mb-4">Добавить черепаху</h1>
  <div class="card"><div class="card-body">
    @include('turtles._form')
  </div></div>
@endsection
