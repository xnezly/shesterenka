@extends('themeAdmin')
@section('content')
    <div class="row g-3">
        @foreach($applicationAll as $application)
            <div class="col-sm-12 col-lg-4">
                <div class="card h-100">
                    <div class="card-header">
                        {{ $application->order->name }}
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"> Метод оплаты: {{ $application->payment->name }}</h5>
                        <p class="card-text" id="date"> Дата создания заявки: {{ $application->date }}</p>
                        <p class="card-text" id="date"> Пользоавтель: {{ $application->user->name }}</p>
                        @if($application->review)
                            <p class="card-text" id="date"> Отзыв пользователя: {{ $application->review }}</p>
                        @endif
                        <p class="card-text" id="status"> Статус заявки: {{ $application->status->name }}</p>
                        <form action="{{ route('status', $application->id) }}" method="post">
                            @csrf
                            <label for="status" class="form-label">Смена статуса</label>
                            <select name="status" class="form-select">
                                @foreach($statuses as $status)
                                    <option value="{{ $status->id }}"> {{ $status->name }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-outline-primary mt-2">Применить</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    @if( session('success'))
        <div id="toast">
            {{ session('success') }}
        </div>
    @endif
    <div class="mt-5 d-flex justify-content-center">
        {{ $applicationAll->links() }}
    </div>
@endsection
