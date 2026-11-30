@extends('layouts.admin')

@section('title', 'Отзывы')

@section('content')
    <h1 class="mb-3">Отзывы</h1>

    <div class="card">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reviews.index') }}" class="form-inline">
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
                <a href="{{ route('admin.reviews.index') }}" class="btn btn-secondary">Сбросить</a>
            </form>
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
                        <th>Отзыв</th>
                        <th>Дата</th>
                        <th>Статус</th>
                        <th style="width: 240px">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reviews as $review)
                        <tr>
                            <td>{{ $review->id }}</td>
                            <td>{{ $review->film->name ?? '—' }}</td>
                            <td>{{ $review->user->fio ?? '—' }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($review->message, 120) }}</td>
                            <td>{{ $review->created_at->format('d.m.Y H:i') }}</td>
                            <td>
                                @if ($review->is_approved)
                                    <span class="badge badge-success">Одобрен</span>
                                @else
                                    <span class="badge badge-warning">На модерации</span>
                                @endif
                            </td>
                            <td>
                                @unless ($review->is_approved)
                                    <form action="{{ route('admin.reviews.approved', $review) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-success">Одобрить</button>
                                    </form>
                                @endunless
                                <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Удалить отзыв?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center">Отзывов не найдено</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $reviews->links() }}</div>
@endsection
