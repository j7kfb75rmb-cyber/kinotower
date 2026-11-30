@extends('layouts.admin')

@section('title', 'Добавление жанра к фильму')

@section('content')
    <h1>Добавить жанр к фильму «{{ $film->name }}»</h1>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.films.categories.store', $film) }}">
                @csrf

                <div class="form-group">
                    <label for="category_id">Жанр</label>
                    <select id="category_id" name="category_id"
                            class="form-control @error('category_id') is-invalid @enderror">
                        <option value="">— выберите —</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ (string) old('category_id') === (string) $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="btn btn-primary">Добавить</button>
                <a href="{{ route('admin.films.categories.index', $film) }}" class="btn btn-secondary">Назад</a>
            </form>
        </div>
    </div>
@endsection