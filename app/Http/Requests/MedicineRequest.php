<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MedicineRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $medicineId = $this->route('medicine')?->id;

        return [
            'manufacturer_id' => ['required', 'integer', 'exists:manufacturers,id'],
            'name' => [
                'required',
                'string',
                'min:4',
                'max:142',
                Rule::unique('medicines')
                    ->where('manufacturer_id', $this->input('manufacturer_id'))
                    ->ignore($medicineId),
            ],
            'description' => ['nullable', 'string', 'max:2000'],
            'form' => ['required', 'string', 'min:3', 'max:50', 'regex:/^[\p{L}\s\-]+$/u'],
            'dosage_mg' => ['required', 'integer', 'between:1,10000'],
            'price' => ['required', 'numeric', 'between:0,1000000'],
            'by_prescription' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Поле «:attribute» обязательно для заполнения.',
            'manufacturer_id.exists' => 'Выбранный производитель не найден в базе данных.',
            'name.min' => 'Название препарата должно быть не короче :min символов.',
            'name.max' => 'Название препарата должно быть не длиннее :max символов.',
            'name.unique' => 'У этого производителя уже есть препарат с таким названием.',
            'form.regex' => 'Форма выпуска может содержать только буквы, пробелы и дефис.',
            'dosage_mg.between' => 'Дозировка должна быть от :min до :max мг.',
            'price.numeric' => 'Цена должна быть числом.',
            'price.between' => 'Цена должна быть от :min до :max ₸.',
        ];
    }

    public function attributes(): array
    {
        return [
            'manufacturer_id' => 'Производитель',
            'name' => 'Название препарата',
            'description' => 'Описание',
            'form' => 'Форма выпуска',
            'dosage_mg' => 'Дозировка',
            'price' => 'Цена',
            'by_prescription' => 'По рецепту',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'by_prescription' => $this->boolean('by_prescription'),
        ]);
    }
}