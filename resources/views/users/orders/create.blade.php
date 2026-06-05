@extends('theme')
@section('content')
    <form action="{{ route('store') }}" method="post"
          class="needs-validation m-auto col-xl-5 col-md-7 col-sm-9 border rounded-2 p-5"
          novalidate>
        @csrf
        <h2 class="text-center">Формирование заявки</h2>
        <label for="order" class="mt-2">Наименование услуги</label>
            <select class="form-select" name="order">
                @foreach($orders as $order)
                    <option value="{{ $order->id }}"> {{ $order->name }}</option>
                @endforeach
            </select>
        <div>
            <label for="date" class="mt-2 label-control">Выбор даты</label>
            <input type="datetime-local" name="date" id="date"
                   class="form-control {{ $errors->has('date') ? 'is-invalid' : '' }}" required>
            <div class="invalid-feedback">
                @error('date')
                {{ $message }}
                @enderror
            </div>
        </div>
        <label for="payment" class="mt-2">Метод оплаты</label>
        <select class="form-select" name="payment">
            @foreach($payments as $payment)
                <option value="{{ $payment->id }}"> {{ $payment->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-outline-primary mt-2 w-100">Отправить</button>
    </form>
@endsection
