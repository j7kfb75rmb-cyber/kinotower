@extends('layouts.admin')

@section('title', isset($country) ? 'Изменение страны' : 'Добавление страны')

@section('content')
    <h1>{{ isset($country) ? 'Изменение страны' : 'Добавление страны' }}</h1>

    <div class="card">
        <div class="card-body">
            <form method="POST"
                  action="{{ isset($country) ? route('admin.countries.update', $country) : route('admin.countries.store') }}">
                @csrf
                @if (isset($country))
                    @method('PUT')
                @endif

                <div class="form-group">
                    <label for="name">Название</label>
                    <input type="text" id="name" name="name"
                           value="{{ old('name', $country->name ?? '') }}"
                           class="form-control @error('name') is-invalid @enderror">
                    @error('name')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Сохранить</button>
                <a href="{{ route('admin.countries.index') }}" class="btn btn-secondary">Назад</a>
            </form>
        </div>
    </div>
@endsection