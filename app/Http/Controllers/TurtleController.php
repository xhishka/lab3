<?php

namespace App\Http\Controllers;

use App\Models\Turtle;
use App\Services\ImageResizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class TurtleController extends Controller
{
    /** Список всех черепах */
    public function index()
    {
        $turtles = Turtle::orderBy('id')->get();

        return view('turtles.index', compact('turtles'));
    }

    /** Форма создания */
    public function create()
    {
        return view('turtles.create', ['turtle' => new Turtle()]);
    }

    /** Сохранение новой черепахи */
    public function store(Request $request, ImageResizer $resizer)
    {
        $data = $request->validate($this->rules(), $this->messages(), $this->attributes());

        if ($request->hasFile('image')) {
            $data['image_path'] = $resizer->store($request->file('image')->getRealPath());
        }
        unset($data['image']);

        Turtle::create($data);

        return redirect()->route('turtles.index')->with('success', 'Черепаха добавлена.');
    }

    /**
     * Подробная информация.
     * AJAX-запрос (модальное окно) получает только фрагмент,
     * обычный запрос — полную страницу.
     */
    public function show(Request $request, Turtle $turtle)
    {
        if ($request->ajax()) {
            return view('turtles._details', compact('turtle'));
        }

        return view('turtles.show', compact('turtle'));
    }

    /** Форма редактирования (та же форма, что и при создании) */
    public function edit(Turtle $turtle)
    {
        return view('turtles.edit', compact('turtle'));
    }

    /** Сохранение изменений */
    public function update(Request $request, Turtle $turtle, ImageResizer $resizer)
    {
        $data = $request->validate($this->rules(), $this->messages(), $this->attributes());

        if ($request->hasFile('image')) {
            if ($turtle->image_path) {
                Storage::disk('public')->delete($turtle->image_path);
            }
            $data['image_path'] = $resizer->store($request->file('image')->getRealPath());
        }
        unset($data['image']);

        $turtle->update($data);

        return redirect()->route('turtles.index')->with('success', 'Изменения сохранены.');
    }

    /** Мягкое удаление (Soft Deletes) */
    public function destroy(Turtle $turtle)
    {
        $turtle->delete();

        return redirect()->route('turtles.index')->with('success', 'Черепаха перемещена в корзину.');
    }

    /** Корзина: удалённые записи */
    public function trashed()
    {
        $turtles = Turtle::onlyTrashed()->latest('deleted_at')->get();

        return view('turtles.trashed', compact('turtles'));
    }

    /** Восстановление из корзины */
    public function restore(int $id)
    {
        Turtle::onlyTrashed()->findOrFail($id)->restore();

        return redirect()->route('turtles.index')->with('success', 'Черепаха восстановлена.');
    }

    // ---------- Validation Rules ----------

    /** Только буквы и знаки препинания, без цифр */
    private const NO_DIGITS = 'regex:/^[\pL\s\-,.:;()\'’]+$/u';

    private function rules(): array
    {
        return [
            'title'             => ['required', 'string', 'max:100', self::NO_DIGITS],
            'latin_name'        => ['required', 'string', 'max:150', self::NO_DIGITS],
            'type'              => ['required', Rule::in(Turtle::TYPES)],
            'short_description' => ['required', 'string', 'min:50', 'max:255'],
            'full_description'  => ['required', 'string', 'min:150', 'max:5000'],
            'size'              => ['nullable', 'integer', 'min:1', 'max:1000'],
            'habitat'           => ['nullable', 'string', 'max:255', self::NO_DIGITS],
            'diet'              => ['nullable', 'string', 'max:255', self::NO_DIGITS],
            'lifespan_min'      => ['nullable', 'integer', 'min:1', 'max:500', 'required_with:lifespan_max'],
            'lifespan_max'      => ['nullable', 'integer', 'min:1', 'max:500', 'required_with:lifespan_min', 'gte:lifespan_min'],
            'discovered_at'     => ['nullable', 'date', 'before_or_equal:today'],
            'image'             => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }

    private function messages(): array
    {
        return [
            'required'        => 'Поле «:attribute» обязательно для заполнения.',
            'required_with'   => 'Заполните оба значения: «от» и «до».',
            'max'             => 'Поле «:attribute» слишком длинное или большое (максимум :max).',
            'min'             => 'Значение поля «:attribute» должно быть не меньше :min.',
            'integer'         => 'Поле «:attribute» должно содержать только цифры.',
            'regex'           => 'Поле «:attribute» не должно содержать цифр и посторонних символов.',
            'gte'             => 'Значение «до» не может быть меньше значения «от».',
            'in'              => 'Выбрано недопустимое значение.',
            'date'            => 'Введите корректную дату.',
            'before_or_equal' => 'Дата не может быть в будущем.',
            'image'           => 'Файл должен быть изображением.',
            'mimes'           => 'Допустимые форматы: JPG, PNG, WebP.',
            'image.max'       => 'Размер файла не должен превышать 5 МБ.',
            'image.uploaded'  => 'Не удалось загрузить файл (возможно, он слишком большой).',
            'short_description.min' => 'Краткое описание должно содержать не менее :min символов.',
            'full_description.min'  => 'Полное описание должно содержать не менее :min символов.',
        ];
    }

    private function attributes(): array
    {
        return [
            'title'             => 'Название',
            'latin_name'        => 'Латинское название',
            'type'              => 'Тип',
            'short_description' => 'Краткое описание',
            'full_description'  => 'Полное описание',
            'size'              => 'Размер панциря',
            'habitat'           => 'Ареал',
            'diet'              => 'Питание',
            'lifespan_min'      => 'Продолжительность жизни (от)',
            'lifespan_max'      => 'Продолжительность жизни (до)',
            'discovered_at'     => 'Дата описания',
            'image'             => 'Изображение',
        ];
    }
}
