@extends('layouts.admin')

@section('title', 'Жанры фильма')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h1>Жанры фильма «{{ $film->name }}»</h1>
        <div>
            <a href="{{ route('admin.films.categories.create', $film) }}" class="btn btn-primary">Добавить жанр</a>
            <a href="{{ route('admin.films.index') }}" class="btn btn-secondary">К фильмам</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th style="width: 80px">ID</th>
                        <th>Название</th>
                        <th style="width: 160px">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td>{{ $category->id }}</td>
                            <td>{{ $category->name }}</td>
                            <td>
                                <form action="{{ route('admin.films.categories.destroy', [$film, $category->id]) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Убрать жанр у фильма?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Убрать</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center">У фильма пока нет жанров</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection