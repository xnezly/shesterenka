@extends('theme')
@section('content')
    <a href="{{ route('create') }}"> Сформировать заявку </a>
    <div class="row">
        @foreach($applications as $application)
            <div class="col">
                <div class="card">
                    <div class="card-header">
                        {{ $application->order->name }}
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"> Метод оплаты: {{ $application->payment->name }}</h5>
                        <p class="card-text" id="status"> Статус заявки: {{ $application->status->name }}</p>
                        <p class="card-text" id="date"> Дата создания заявки: {{ $application->date }}</p>
                        @if($application->review)
                        <p class="card-text" id="date"> Ваш отзыв: {{ $application->review }}</p>
                        @else
                        <form class="d-flex flex-column" action="{{ route('review', $application->id) }}" method="post">
                            @csrf
                            <label for="review">Оставить отзыв</label>
                            <textarea name="review" id="review" ></textarea>
                            <button type="submit">Отправить</button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
