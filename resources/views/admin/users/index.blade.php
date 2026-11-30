@extends('layouts.admin')

@section('title', 'Пользователи')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h1>Пользователи</h1>
        <div>
            <a href="{{ route('admin.users.index') }}"
               class="btn {{ $trashed ? 'btn-outline-primary' : 'btn-primary' }}">Активные</a>
            <a href="{{ route('admin.users.index', ['trashed' => 1]) }}"
               class="btn {{ $trashed ? 'btn-primary' : 'btn-outline-primary' }}">Удалённые</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0 table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th style="width: 60px">ID</th>
                        <th>ФИО</th>
                        <th>Дата рождения</th>
                        <th>Пол</th>
                        <th>Email</th>
                        <th>{{ $trashed ? 'Удалён' : 'Регистрация' }}</th>
                        <th style="width: 160px">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->fio }}</td>
                            <td>{{ $user->birthday ? $user->birthday->format('d.m.Y') : '—' }}</td>
                            <td>{{ $user->gender->name ?? '—' }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                {{ $trashed ? $user->deleted_at->format('d.m.Y H:i') : $user->created_at->format('d.m.Y H:i') }}
                            </td>
                            <td>
                                @if ($trashed)
                                    <form action="{{ route('admin.users.restore', $user) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Восстановить пользователя?')">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success">Восстановить</button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Удалить пользователя?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Удалить</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center">Пользователей нет</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $users->links() }}</div>
@endsection