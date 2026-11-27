{{-- Общая форма для создания и редактирования. Ожидает переменную $turtle. --}}
@php
  $isEdit = $turtle->exists;
  // Текстовые поля, в которых нельзя писать цифры.
  // имя поля => [подпись, maxlength, обязательное]
  $textFields = [
    'title'      => ['Название', 100, true],
    'latin_name' => ['Латинское название', 150, true],
    'habitat'    => ['Ареал', 255, false],
    'diet'       => ['Питание', 255, false],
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
               data-filter="letters" pattern="\D+" title="Цифры вводить нельзя"
               value="{{ old($name, $turtle->$name) }}" @required($required)
               class="form-control @error($name) is-invalid @enderror">
        <div class="invalid-feedback">{{ $errors->first($name) ?: 'Заполните поле без цифр.' }}</div>
      </div>
    @endforeach

    <div class="col-md-6">
      <label for="size" class="form-label">Размер панциря, см</label>
      <input type="text" inputmode="numeric" id="size" name="size" maxlength="4"
             data-filter="digits" pattern="\d+" title="Только цифры"
             value="{{ old('size', $turtle->size) }}"
             class="form-control @error('size') is-invalid @enderror">
      <div class="invalid-feedback">{{ $errors->first('size') ?: 'Введите число (только цифры).' }}</div>
    </div>

    <div class="col-md-6">
      <label for="lifespan_min" class="form-label">Продолжительность жизни, лет</label>
      <div class="input-group has-validation">
        <span class="input-group-text">от</span>
        <input type="text" inputmode="numeric" id="lifespan_min" name="lifespan_min" maxlength="3"
               data-filter="digits" pattern="\d+" title="Только цифры"
               value="{{ old('lifespan_min', $turtle->lifespan_min) }}"
               class="form-control @if($errors->has('lifespan_min') || $errors->has('lifespan_max')) is-invalid @endif">
        <span class="input-group-text">до</span>
        <input type="text" inputmode="numeric" id="lifespan_max" name="lifespan_max" maxlength="3"
               data-filter="digits" pattern="\d+" title="Только цифры"
               value="{{ old('lifespan_max', $turtle->lifespan_max) }}"
               class="form-control @if($errors->has('lifespan_max') || $errors->has('lifespan_min')) is-invalid @endif">
        <div class="invalid-feedback">{{ $errors->first('lifespan_min') ?: ($errors->first('lifespan_max') ?: 'Введите числа (только цифры).') }}</div>
      </div>
    </div>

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
      <input type="text" id="short_description" name="short_description" maxlength="255" minlength="50" required
             value="{{ old('short_description', $turtle->short_description) }}"
             class="form-control @error('short_description') is-invalid @enderror">
      <div class="invalid-feedback">{{ $errors->first('short_description') ?: 'Введите не менее 50 символов.' }}</div>
      <div class="form-text">Не менее 50 символов.</div>
    </div>

    <div class="col-12">
      <label for="full_description" class="form-label">Полное описание <span class="text-danger">*</span></label>
      <textarea id="full_description" name="full_description" rows="5" minlength="150" maxlength="5000" required
                class="form-control @error('full_description') is-invalid @enderror">{{ old('full_description', $turtle->full_description) }}</textarea>
      <div class="invalid-feedback">{{ $errors->first('full_description') ?: 'Введите не менее 150 символов.' }}</div>
      <div class="form-text">Не менее 150 символов.</div>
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
