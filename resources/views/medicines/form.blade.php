@extends('layouts.app')

@section('content')
<h1>{{ $title }}</h1>

<form method="POST" class="col-lg-8"
      action="{{ $medicine->exists ? route('medicines.update', $medicine) : route('medicines.store') }}">
    @csrf
    @if ($medicine->exists)
        @method('PUT')
    @endif

    <div class="mb-3">
        <label class="form-label">Производитель</label>
        <select name="manufacturer_id" class="form-select @error('manufacturer_id') is-invalid @enderror">
            @foreach ($manufacturers as $manufacturer)
                <option value="{{ $manufacturer->id }}"
                    @selected(old('manufacturer_id', $medicine->manufacturer_id) == $manufacturer->id)>
                    {{ $manufacturer->name }} ({{ $manufacturer->country }})
                </option>
            @endforeach
        </select>
        @error('manufacturer_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Название препарата</label>
        <input type="text" name="name" value="{{ old('name', $medicine->name) }}"
               class="form-control @error('name') is-invalid @enderror">
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Форма выпуска</label>
        <input type="text" name="form" value="{{ old('form', $medicine->form) }}"
               placeholder="например: таблетки, капсулы, сироп"
               class="form-control @error('form') is-invalid @enderror">
        @error('form')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Дозировка (мг)</label>
        <input type="number" name="dosage_mg" value="{{ old('dosage_mg', $medicine->dosage_mg) }}"
               class="form-control @error('dosage_mg') is-invalid @enderror">
        @error('dosage_mg')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Цена (₸)</label>
        <input type="number" step="0.01" name="price" value="{{ old('price', $medicine->price) }}"
               class="form-control @error('price') is-invalid @enderror">
        @error('price')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Описание (необязательно)</label>
        <textarea name="description" rows="3"
                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $medicine->description) }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-check mb-3">
        <input type="checkbox" name="by_prescription" value="1" id="by_prescription"
               class="form-check-input" @checked(old('by_prescription', $medicine->by_prescription))>
        <label class="form-check-label" for="by_prescription">Отпускается по рецепту</label>
    </div>

    <button class="btn btn-primary">Сохранить</button>
    <a href="{{ route('medicines.index') }}" class="btn btn-link">Отмена</a>
</form>
@endsection