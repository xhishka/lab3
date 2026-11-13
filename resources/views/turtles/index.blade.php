@extends('layouts.app')

@section('title', 'Скрытошейные черепахи')

@section('content')
  <h1 class="text-center mb-5 text-dark">Скрытошейные черепахи</h1>

  <div class="row g-4">
    @forelse($turtles as $turtle)
      <div class="col-12 col-sm-6 col-lg-4">
        <div class="card h-100 card-color-{{ ($loop->index % 5) + 1 }}">
          <img src="{{ $turtle->image_url }}" class="card-img-top card-img-custom" alt="{{ $turtle->title }}">
          <div class="card-body d-flex flex-column">
            <span class="badge bg-dark align-self-start mb-2 text-uppercase">{{ $turtle->type }}</span>
            <h5 class="card-title">{{ $turtle->title }}</h5>
            <p class="card-text small">
              <strong>Лат. название:</strong> {{ $turtle->latin_name }}<br>
              {{ $turtle->short_description }}
            </p>

            <div class="mt-auto d-flex gap-2">
              {{-- Ссылка на действие show; JS открывает её содержимое в модальном окне --}}
              <a href="{{ route('turtles.show', $turtle) }}" class="btn btn-primary flex-grow-1 open-modal-btn"
                 data-title="{{ $turtle->title }}">Подробнее</a>

              <a href="{{ route('turtles.edit', $turtle) }}" class="btn btn-outline-secondary"
                 title="Редактировать" aria-label="Редактировать">
                <i class="fas fa-pen"></i>
              </a>

              <form method="POST" action="{{ route('turtles.destroy', $turtle) }}"
                    data-confirm="Переместить «{{ $turtle->title }}» в корзину?">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger" title="Удалить" aria-label="Удалить">
                  <i class="fas fa-trash"></i>
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
    @empty
      <div class="col-12">
        <div class="alert alert-info text-center">
          Пока нет ни одной черепахи.
          <a href="{{ route('turtles.create') }}">Добавить</a>
        </div>
      </div>
    @endforelse
  </div>
@endsection

@section('modals')
  <div class="modal fade" id="turtleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
        </div>
        <div class="modal-body"></div>
        <div class="modal-footer justify-content-between">
          <button type="button" class="btn btn-outline-secondary" id="prevTurtle">
            <i class="fas fa-arrow-left"></i> Предыдущая
          </button>
          <small class="text-muted d-none d-md-inline">
            <i class="fas fa-keyboard"></i> Используйте ← и → для переключения
          </small>
          <button type="button" class="btn btn-outline-secondary" id="nextTurtle">
            Следующая <i class="fas fa-arrow-right"></i>
          </button>
        </div>
      </div>
    </div>
  </div>
@endsection