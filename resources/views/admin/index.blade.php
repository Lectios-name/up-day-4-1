@extends('welcome')
 
@section('content')
<h2>Панель управления администратора</h2>
 
<div class="table-responsive shadow-sm bg-white rounded mt-3 p-3">
    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>ФИО пользователя</th>
                <th>Контакты</th>
                <th>Курс</th>
                <th>Дата начала</th>
                <th>Оплата</th>
                <th>Статус</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach($applications as $app)
                <tr>
                    <td>{{ $app->id }}</td>
                    <td>{{ $app->user->name }}</td>
                    <td>{{ $app->user->phone }}<br><small class="text-muted">{{ $app->user->email }}</small></td>
                    <td>{{ $app->course->title }}</td>
                    <td>{{ $app->start_date }}</td>
                    <td>{{ $app->payment_method }}</td>
                    <td>
                        <span class="badge bg-{{ $app->status === 'Новая' ? 'secondary' : ($app->status === 'Идет обучение' ? 'info' : 'success') }}">
                            {{ $app->status }}
                        </span>
                    </td>
                    <td>
                        <form action="{{ route('admin.status', $app->id) }}" method="POST" class="d-flex">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="form-select form-select-sm me-2">
                                <option value="Новая" {{ $app->status === 'Новая' ? 'selected' : '' }}>Новая</option>
                                <option value="Идет обучение" {{ $app->status === 'Идет обучение' ? 'selected' : '' }}>Идет обучение</option>
                                <option value="Обучение завершено" {{ $app->status === 'Обучение завершено' ? 'selected' : '' }}>Обучение завершено</option>
                            </select>
                            <button class="btn btn-sm btn-primary">Изменить</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection