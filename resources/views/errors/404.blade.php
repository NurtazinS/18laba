@extends('layouts.app')

@section('content')
<div class="alert alert-warning">
    <h1 class="h3">Ошибка 404 — страница не найдена</h1>
    <p class="mb-0">Запрошенный путь: <code>/{{ request()->path() }}</code></p>
</div>
<a href="{{ route('catalog.index') }}" class="btn btn-primary">&larr; Вернуться в каталог</a>
@endsection