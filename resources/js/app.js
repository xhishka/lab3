import $ from 'jquery';
import * as bootstrap from 'bootstrap';
import '../scss/app.scss';

window.$ = window.jQuery = $;

// ============ Фильтр ввода в полях формы ============
// data-filter="digits"  — только цифры (размер, продолжительность жизни)
// data-filter="letters" — без цифр (название, латинское название, ареал, питание)
const inputFilters = {
  digits: /\D/g,
  letters: /[^\p{L}\s\-,.:;()'’]/gu,
};

$(document).on('input', '[data-filter]', function () {
  const re = inputFilters[this.dataset.filter];
  if (!re) return;
  const cleaned = this.value.replace(re, '');
  if (cleaned !== this.value) this.value = cleaned;
});

// ============ Слова с подсказками ============
// Ключ — начало слова (подходят любые окончания), значение — текст подсказки.
const terms = {
  'карапакс': 'Верхняя (спинная) часть панциря.',
  'пластрон': 'Нижняя (брюшная) часть панциря.',
  'панцир': 'Костная оболочка, которая защищает тело черепахи.',
  'перемычк': 'Костный мост, соединяющий верхнюю и нижнюю части панциря.',
  'ласт': 'Видоизменённые конечности для плавания.',
  'скелет': 'Внутренний костный каркас тела.',
  'пресн': 'Пресные водоёмы — с неосолённой водой: реки, озёра, пруды.',
};

const termsRegex = new RegExp(`(?<![а-яё])(${Object.keys(terms).join('|')})[а-яё]*`, 'gi');

function addTooltips(root) {
  root.querySelectorAll('[data-terms]').forEach((el) => {
    el.innerHTML = el.innerHTML.replace(termsRegex, (word, stem) => {
      const hint = terms[stem.toLowerCase()];
      return `<span class="term" data-bs-toggle="tooltip" data-bs-title="${hint}">${word}</span>`;
    });
  });
  root.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => new bootstrap.Tooltip(el));
}

function disposeTooltips(root) {
  root.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => {
    bootstrap.Tooltip.getInstance(el)?.dispose();
  });
}

// Подсказки на отдельной странице show
addTooltips(document);

// ============ Модальное окно «Подробнее» ============
// Содержимое берётся с действия show контроллера (отдельное blade-представление).
// Кнопки «Предыдущая» / «Следующая» и стрелки ← → переключают карточки по кругу.
const modalEl = document.getElementById('turtleModal');

if (modalEl) {
  const modal = new bootstrap.Modal(modalEl);
  const modalTitle = modalEl.querySelector('.modal-title');
  const modalBody = modalEl.querySelector('.modal-body');
  const prevBtn = modalEl.querySelector('#prevTurtle');
  const nextBtn = modalEl.querySelector('#nextTurtle');

  const links = Array.from(document.querySelectorAll('.open-modal-btn'));
  let current = 0;
  let requestId = 0; // защита от "гонки" при быстром переключении

  async function load(index) {
    current = (index + links.length) % links.length;
    const link = links[current];
    const myRequest = ++requestId;

    disposeTooltips(modalBody);
    modalTitle.textContent = link.dataset.title;
    modalBody.innerHTML =
      '<div class="text-center py-5"><i class="fas fa-spinner spinner-icon fa-2x text-primary"></i></div>';

    try {
      const response = await fetch(link.href, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
      });
      if (!response.ok) throw new Error(`HTTP ${response.status}`);
      const html = await response.text();
      if (myRequest !== requestId) return; // уже запрошена другая карточка
      modalBody.innerHTML = html;
      addTooltips(modalBody);
    } catch (err) {
      if (myRequest !== requestId) return;
      modalBody.innerHTML = '<div class="alert alert-danger mb-0">Не удалось загрузить данные.</div>';
    }
  }

  // клик по «Подробнее»
  document.addEventListener('click', (e) => {
    const link = e.target.closest('.open-modal-btn');
    if (!link) return;

    e.preventDefault(); // без JS ссылка просто откроет страницу show
    modal.show();
    load(links.indexOf(link));
  });

  // кнопки переключения
  prevBtn.addEventListener('click', () => load(current - 1));
  nextBtn.addEventListener('click', () => load(current + 1));

  // стрелки клавиатуры
  document.addEventListener('keydown', (e) => {
    if (!modalEl.classList.contains('show')) return;
    if (e.key === 'ArrowRight') load(current + 1);
    else if (e.key === 'ArrowLeft') load(current - 1);
  });

  modalEl.addEventListener('hidden.bs.modal', () => {
    requestId++;
    disposeTooltips(modalBody);
    modalBody.innerHTML = '';
  });
}

// ============ Подтверждение удаления (jQuery) ============
$(document).on('submit', 'form[data-confirm]', function (e) {
  if (!window.confirm(this.dataset.confirm)) {
    e.preventDefault();
  }
});

// ============ HTML5 / Bootstrap-валидация форм (jQuery) ============
$(document).on('submit', 'form.needs-validation', function (e) {
  if (!this.checkValidity()) {
    e.preventDefault();
    e.stopPropagation();
  }
  $(this).addClass('was-validated');
});