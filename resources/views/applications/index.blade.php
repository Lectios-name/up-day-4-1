@extends('welcome')
 
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>История моих заявок</h2>
    <a href="{{ route('applications.create') }}" class="btn btn-success">Оформить новую заявку</a>
</div>
 
@if($applications->isEmpty())
    <p>У вас пока нет поданых заявок.</p>
@else
    <div class="row">
        @foreach($applications as $app)
            <div class="col-md-6 mb-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">{{ $app->course->title }}</h5>
                        <p class="mb-1"><strong>Дата начала:</strong> {{ $app->start_date }}</p>
                        <p class="mb-1"><strong>Способ оплаты:</strong> {{ $app->payment_method }}</p>
                        <p class="mb-2"><strong>Статус:</strong> 
                            <span class="badge bg-{{ $app->status === 'Новая' ? 'secondary' : ($app->status === 'Идет обучение' ? 'info' : 'success') }}">
                                {{ $app->status }}
                            </span>
                        </p>
 
                        <hr>
                        <h6>Отзыв об услуге:</h6>
                        @if($app->review)
                            <p class="text-muted mb-0"><em>"{{ $app->review }}"</em></p>
                        @else
                            <form action="{{ route('applications.review', $app->id) }}" method="POST">
                                @csrf
                                <div class="mb-2">
                                    <textarea name="review" class="form-control form-control-sm" placeholder="Оставьте отзыв..." required></textarea>
                                </div>
                                <button class="btn btn-sm btn-outline-primary">Сохранить отзыв</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection