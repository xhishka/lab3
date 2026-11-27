{{-- Фрагмент: используется и в модальном окне, и на странице show --}}
<img src="{{ $turtle->image_url }}" class="img-fluid rounded mb-3 w-100" alt="{{ $turtle->title }}">

<p><strong>Лат. название:</strong> {{ $turtle->latin_name }}</p>
<p data-terms>{{ $turtle->full_description }}</p>
<p class="text-muted small mb-2">Наведите курсор на подчёркнутые слова — появится подсказка.</p>

<ul class="list-group">
  <li class="list-group-item"><strong>Тип:</strong> {{ $turtle->type }}</li>
  <li class="list-group-item"><strong>Размер панциря:</strong> {{ $turtle->size ? $turtle->size . ' см' : '—' }}</li>
  <li class="list-group-item"><strong>Ареал:</strong> {{ $turtle->habitat ?? '—' }}</li>
  <li class="list-group-item"><strong>Питание:</strong> {{ $turtle->diet ?? '—' }}</li>
  <li class="list-group-item"><strong>Продолжительность жизни:</strong> {{ $turtle->lifespan_label ?? '—' }}</li>
  <li class="list-group-item">
    <strong>Дата описания:</strong> {{ $turtle->discovered_at?->format('d.m.Y') ?? '—' }}
  </li>
</ul>
