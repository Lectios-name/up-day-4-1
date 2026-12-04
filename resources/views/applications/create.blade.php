@extends('welcome')
 
@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold">Оформление заявки на курс</div>
            <div class="card-body">
                <form action="{{ route('applications.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Выберите курс</label>
                        <select name="course_id" class="form-select" required>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}">{{ $course->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Предпочтительная дата начала обучения</label>
                        <input type="date" name="start_date" class="form-control" min="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Способ оплаты</label>
                        <select name="payment_method" class="form-select" required>
                            <option value="Банковская карта">Банковская карта</option>
                            <option value="Наличные">Наличные</option>
                            <option value="Безналичный расчет">Безналичный расчет</option>
                        </select>
                    </div>
                    <button class="btn btn-primary w-100">Отправить заявку</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection