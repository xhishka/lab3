@extends('layouts.app')

@section('title', $turtle->title)

@section('content')
  <a href="{{ route('turtles.index') }}" class="btn btn-link ps-0 mb-3">
    <i class="fas fa-arrow-left"></i> К списку
  </a>

  <div class="card">
    <div class="card-body">
      <h1 class="h3 mb-3">{{ $turtle->title }}</h1>

      @include('turtles._details')

      <div class="d-flex gap-2 mt-4">
        <a href="{{ route('turtles.edit', $turtle) }}" class="btn btn-primary">
          <i class="fas fa-pen"></i> Редактировать
        </a>
        <form method="POST" action="{{ route('turtles.destroy', $turtle) }}"
              data-confirm="Переместить «{{ $turtle->title }}» в корзину?">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-outline-danger">
            <i class="fas fa-trash"></i> Удалить
          </button>
        </form>
      </div>
    </div>
  </div>
@endsection
