@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h1>{{ $title }}</h1>
    <a href="{{ route('medicines.create') }}" class="btn btn-success align-self-center">+ Добавить</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-auto">
        <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Поиск по названию...">
    </div>
    <div class="col-auto">
        <button class="btn btn-secondary">Найти</button>
    </div>
    @if (request('q'))
        <div class="col-auto">
            <a href="{{ route('medicines.index') }}" class="btn btn-outline-secondary">Сбросить</a>
        </div>
    @endif
</form>

<table class="table table-striped align-middle">
    <thead>
        <tr>
            <th>#</th>
            <th>Препарат</th>
            <th>Производитель</th>
            <th>Форма</th>
            <th>Дозировка</th>
            <th>Цена</th>
            <th>Отпуск</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
    @forelse ($medicines as $medicine)
        <tr>
            <td>{{ $medicine->id }}</td>
            <td>{{ $medicine->name }}</td>
            <td>{{ $medicine->manufacturer->name }}</td>
            <td>{{ $medicine->form }}</td>
            <td>{{ $medicine->dosage_mg }} мг</td>
            <td>{{ number_format($medicine->price, 2, ',', ' ') }} ₸</td>
            <td>
                @if ($medicine->by_prescription)
                    <span class="badge bg-danger">По рецепту</span>
                @else
                    <span class="badge bg-success">Без рецепта</span>
                @endif
            </td>
            <td class="text-end text-nowrap">
                <a href="{{ route('medicines.edit', $medicine) }}" class="btn btn-sm btn-outline-primary">Изменить</a>
                <form method="POST" action="{{ route('medicines.destroy', $medicine) }}" class="d-inline"
                      onsubmit="return confirm('Удалить препарат «{{ $medicine->name }}»?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Удалить</button>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="8" class="text-muted">Ничего не найдено.</td>
        </tr>
    @endforelse
    </tbody>
</table>

{{ $medicines->links() }}
@endsection