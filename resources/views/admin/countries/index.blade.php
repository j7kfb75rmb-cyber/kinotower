@extends('layouts.admin')

@section('title', 'Страны')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h1>Страны</h1>
        <div>
            <a href="{{ route('admin.countries.create') }}" class="btn btn-primary">Добавить страну</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th style="width: 80px">ID</th>
                        <th>Название</th>
                        <th style="width: 220px">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($countries as $country)
                        <tr>
                            <td>{{ $country->id }}</td>
                            <td>{{ $country->name }}</td>
                            <td>
                                <a href="{{ route('admin.countries.edit', $country) }}" class="btn btn-sm btn-warning">Изменить</a>
                                <form action="{{ route('admin.countries.destroy', $country) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Удалить страну?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center">Стран пока нет</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $countries->links() }}</div>
@endsection