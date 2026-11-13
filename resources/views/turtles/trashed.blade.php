@extends('layouts.app')

@section('title', 'Корзина')

@section('content')
  <h1 class="h3 mb-4">Корзина</h1>

  @if($turtles->isEmpty())
    <div class="alert alert-info">Корзина пуста.</div>
  @else
    <div class="table-responsive">
      <table class="table table-striped align-middle bg-white">
        <thead>
          <tr><th>Название</th><th>Лат. название</th><th>Удалена</th><th></th></tr>
        </thead>
        <tbody>
          @foreach($turtles as $turtle)
            <tr>
              <td>{{ $turtle->title }}</td>
              <td>{{ $turtle->latin_name }}</td>
              <td>{{ $turtle->deleted_at->format('d.m.Y H:i') }}</td>
              <td class="text-end">
                <form method="POST" action="{{ route('turtles.restore', $turtle->id) }}">
                  @csrf
                  @method('PATCH')
                  <button type="submit" class="btn btn-sm btn-success">
                    <i class="fas fa-undo"></i> Восстановить
                  </button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @endif

  <a href="{{ route('turtles.index') }}" class="btn btn-link ps-0">
    <i class="fas fa-arrow-left"></i> К списку
  </a>
@endsection
