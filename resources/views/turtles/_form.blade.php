{{-- Общая форма для создания и редактирования. Ожидает переменную $turtle. --}}
@php
  $isEdit = $turtle->exists;
  // имя поля => [подпись, maxlength, обязательное]
  $textFields = [
    'title'      => ['Название', 100, true],
    'latin_name' => ['Латинское название', 150, true],
    'size'       => ['Размер', 255, false],
    'habitat'    => ['Ареал', 255, false],
    'diet'       => ['Питание', 255, false],
    'lifespan'   => ['Продолжительность жизни', 255, false],
  ];
@endphp

<form method="POST"
      action="{{ $isEdit ? route('turtles.update', $turtle) : route('turtles.store') }}"
      enctype="multipart/form-data" class="needs-validation" novalidate>
  @csrf
  @if($isEdit)
    @method('PUT')
  @endif

  <div class="row g-3">

    @foreach($textFields as $name => [$label, $max, $required])
      <div class="col-md-6">
        <label for="{{ $name }}" class="form-label">
          {{ $label }}@if($required) <span class="text-danger">*</span>@endif
        </label>
        <input type="text" id="{{ $name }}" name="{{ $name }}" maxlength="{{ $max }}"
               value="{{ old($name, $turtle->$name) }}" @required($required)
               class="form-control @error($name) is-invalid @enderror">
        <div class="invalid-feedback">{{ $errors->first($name) ?: 'Заполните поле.' }}</div>
      </div>
    @endforeach

    <div class="col-md-6">
      <label for="type" class="form-label">Тип <span class="text-danger">*</span></label>
      <select id="type" name="type" required class="form-select @error('type') is-invalid @enderror">
        <option value="">— выберите —</option>
        @foreach(\App\Models\Turtle::TYPES as $type)
          <option value="{{ $type }}" @selected(old('type', $turtle->type) === $type)>{{ $type }}</option>
        @endforeach
      </select>
      <div class="invalid-feedback">{{ $errors->first('type') ?: 'Выберите тип.' }}</div>
    </div>

    <div class="col-md-6">
      <label for="discovered_at" class="form-label">Дата описания</label>
      <input type="date" id="discovered_at" name="discovered_at" max="{{ now()->toDateString() }}"
             value="{{ old('discovered_at', $turtle->discovered_at?->format('Y-m-d')) }}"
             class="form-control @error('discovered_at') is-invalid @enderror">
      <div class="invalid-feedback">{{ $errors->first('discovered_at') ?: 'Введите корректную дату.' }}</div>
    </div>

    <div class="col-12">
      <label for="short_description" class="form-label">Краткое описание <span class="text-danger">*</span></label>
      <input type="text" id="short_description" name="short_description" maxlength="255" required
             value="{{ old('short_description', $turtle->short_description) }}"
             class="form-control @error('short_description') is-invalid @enderror">
      <div class="invalid-feedback">{{ $errors->first('short_description') ?: 'Заполните поле.' }}</div>
    </div>

    <div class="col-12">
      <label for="full_description" class="form-label">Полное описание <span class="text-danger">*</span></label>
      <textarea id="full_description" name="full_description" rows="5" maxlength="5000" required
                class="form-control @error('full_description') is-invalid @enderror">{{ old('full_description', $turtle->full_description) }}</textarea>
      <div class="invalid-feedback">{{ $errors->first('full_description') ?: 'Заполните поле.' }}</div>
    </div>

    <div class="col-12">
      <label for="image" class="form-label">Изображение</label>
      <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp"
             class="form-control @error('image') is-invalid @enderror">
      <div class="invalid-feedback">{{ $errors->first('image') ?: 'Выберите файл JPG, PNG или WebP.' }}</div>
      <div class="form-text">JPG, PNG или WebP до 5 МБ. Будет автоматически приведено к размеру 720×400.</div>

      @if($isEdit && $turtle->image_path)
        <img src="{{ $turtle->image_url }}" alt="Текущее изображение" class="img-thumbnail mt-2" style="max-height: 120px">
      @endif
    </div>
  </div>

  <div class="d-flex gap-2 mt-4">
    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Сохранить</button>
    <a href="{{ route('turtles.index') }}" class="btn btn-outline-secondary">Отмена</a>
  </div>
</form>
