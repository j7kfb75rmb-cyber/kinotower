@extends('layouts.admin')

@section('title', isset($category) ? 'Изменение жанра' : 'Добавление жанра')

@section('content')
    <h1>{{ isset($category) ? 'Изменение жанра' : 'Добавление жанра' }}</h1>

    <div class="card">
        <div class="card-body">
            <form method="POST"
                  action="{{ isset($category) ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
                @csrf
                @if (isset($category))
                    @method('PUT')
                @endif

                <div class="form-group">
                    <label for="name">Название</label>
                    <input type="text" id="name" name="name"
                           value="{{ old('name', $category->name ?? '') }}"
                           class="form-control @error('name') is-invalid @enderror">
                    @error('name')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="parent_id">Родительский жанр</label>
                    <select id="parent_id" name="parent_id"
                            class="form-control @error('parent_id') is-invalid @enderror">
                        <option value="">— нет —</option>
                        @foreach ($parents as $parent)
                            <option value="{{ $parent->id }}"
                                {{ (string) old('parent_id', $category->parent_id ?? '') === (string) $parent->id ? 'selected' : '' }}>
                                {{ $parent->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('parent_id')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Сохранить</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Назад</a>
            </form>
        </div>
    </div>
@endsection