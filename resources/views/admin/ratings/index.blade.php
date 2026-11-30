@extends('layouts.admin')

@section('title', 'Оценки')

@section('content')
    <h1 class="mb-3">Оценки</h1>

    <div class="card">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.ratings.index') }}" class="form-inline">
                <label class="mr-2" for="film_id">Фильм</label>
                <select name="film_id" id="film_id" class="form-control mr-3">
                    <option value="">Все фильмы</option>
                    @foreach ($films as $film)
                        <option value="{{ $film->id }}"
                            {{ (string) request('film_id') === (string) $film->id ? 'selected' : '' }}>
                            {{ $film->name }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary mr-2">Показать</button>
                <a href="{{ route('admin.ratings.index') }}" class="btn btn-secondary">Сбросить</a>
            </form>

            @if (!is_null($average))
                <p class="mt-3 mb-0">Средняя оценка фильма: <b>{{ number_format($average, 1) }}</b></p>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0 table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th style="width: 60px">ID</th>
                        <th>Фильм</th>
                        <th>Пользователь</th>
                        <th>Оценка</th>
                        <th>Дата</th>
                        <th style="width: 120px">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($ratings as $rating)
                        <tr>
                            <td>{{ $rating->id }}</td>
                            <td>{{ $rating->film->name ?? '—' }}</td>
                            <td>{{ $rating->user->fio ?? '—' }}</td>
                            <td>{{ $rating->ball }}</td>
                            <td>{{ $rating->created_at->format('d.m.Y H:i') }}</td>
                            <td>
                                <form action="{{ route('admin.ratings.destroy', $rating) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Удалить оценку?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center">Оценок не найдено</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $ratings->links() }}</div>
@endsection