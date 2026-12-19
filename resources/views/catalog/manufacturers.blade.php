@extends('layouts.app')

@section('content')
<h1>{{ $title }}</h1>

<ul class="list-group col-md-6 mb-3">
    @foreach ($manufacturers as $manufacturer)
        <li class="list-group-item">
            <a href="{{ route('catalog.manufacturer', $manufacturer) }}">
                {{ $manufacturer }}
            </a>
        </li>
    @endforeach
</ul>

<a href="{{ route('catalog.index') }}">&larr; К каталогу</a>
@endsection