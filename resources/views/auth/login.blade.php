@extends('theme')
@section('content')
    <form action="{{ route('login') }}" method="post"
          class="needs-validation m-auto col-xl-5 col-md-7 col-sm-9 border rounded-2 p-5 anim-form"
          novalidate>
        @csrf
        <h2 class="text-center">Вход</h2>
        <div>
            <label for="login" class="mt-2 label-control">Логин</label>
            <input type="text" name="login" id="login"
                   class="form-control {{ $errors->has('login') ? 'is-invalid' : '' }}" required>
            <div class="invalid-feedback">
                @error('login')
                {{ $message }}
                @enderror
            </div>
        </div>
        <div>
            <label for="password" class="mt-2 label-control">Пароль</label>
            <input type="password" name="password" id="password"
                   class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}" required>
            <div class="invalid-feedback">
                @error('password')
                {{ $message }}
                @enderror
            </div>
        </div>
        <button type="submit" class="btn btn-outline-primary mt-2 w-100">Войти</button>
        <p class="text-center mt-2">Еще не зарегестрированы? <a class="text-decoration-none" href="{{ route('register') }}">Регистрация</a>
        </p>
    </form>
@endsection
