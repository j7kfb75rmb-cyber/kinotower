@extends('layouts.admin')

@section('title', 'Фильмы')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h1>Фильмы</h1>
        <div>
            <a href="{{ route('admin.films.create') }}" class="btn btn-primary">Добавить фильм</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.films.index') }}" class="form-inline">
                <label class="mr-2" for="country_id">Страна</label>
                <select name="country_id" id="country_id" class="form-control mr-3">
                    <option value="">Все</option>
                    @foreach ($countries as $country)
                        <option value="{{ $country->id }}"
                            {{ (string) request('country_id') === (string) $country->id ? 'selected' : '' }}>
                            {{ $country->name }}
                        </option>
                    @endforeach
                </select>

                <label class="mr-2" for="category_id">Жанр</label>
                <select name="category_id" id="category_id" class="form-control mr-3">
                    <option value="">Все</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ (string) request('category_id') === (string) $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="btn btn-primary mr-2">Фильтровать</button>
                <a href="{{ route('admin.films.index') }}" class="btn btn-secondary">Сбросить</a>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0 table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th style="width: 60px">ID</th>
                        <th>Название</th>
                        <th>Страна</th>
                        <th>Жанры</th>
                        <th>Год</th>
                        <th>Мин.</th>
                        <th>Возраст</th>
                        <th style="width: 430px">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($films as $film)
                        <tr>
                            <td>{{ $film->id }}</td>
                            <td>{{ $film->name }}</td>
                            <td>{{ $film->country->name ?? '—' }}</td>
                            <td>{{ $film->categories->pluck('name')->join(', ') ?: '—' }}</td>
                            <td>{{ $film->year_of_issue }}</td>
                            <td>{{ $film->duration }}</td>
                            <td>{{ $film->age }}+</td>
                            <td>
                                <a href="{{ route('admin.films.categories.index', $film) }}" class="btn btn-sm btn-info">Жанры</a>
                                <a href="{{ route('admin.reviews.index', ['film_id' => $film->id]) }}" class="btn btn-sm btn-secondary">Отзывы</a>
                                <a href="{{ route('admin.ratings.index', ['film_id' => $film->id]) }}" class="btn btn-sm btn-secondary">Оценки</a>
                                <a href="{{ route('admin.films.edit', $film) }}" class="btn btn-sm btn-warning">Изменить</a>
                                <form action="{{ route('admin.films.destroy', $film) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Удалить фильм?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center">Фильмов не найдено</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $films->links() }}</div>
@endsection

