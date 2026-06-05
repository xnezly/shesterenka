@extends('theme')
@section('content')
    <form action="{{ route('register') }}" method="post"
          class="needs-validation m-auto col-xl-5 col-md-7 col-sm-9 border rounded-2 p-5 anim-form"
          novalidate>
        @csrf
        <h2 class="text-center">Регистрация</h2>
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
        <div>
            <label for="name" class="mt-2 label-control">ФИО</label>
            <input type="text" name="name" id="name"
                   class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" required>
            <div class="invalid-feedback">
                @error('name')
                {{ $message }}
                @enderror
            </div>
        </div>
        <div>
            <label for="phone" class="mt-2 label-control">Номер телефона</label>
            <input type="tel" name="phone" id="phone"
                   class="form-control {{ $errors->has('phone') ? 'is-invalid' : '' }}" required>
            <div class="invalid-feedback">
                @error('phone')
                {{ $message }}
                @enderror
            </div>
        </div>
        <div>
            <label for="email" class="mt-2 label-control">Email</label>
            <input type="email" name="email" id="email"
                   class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}" required>
            <div class="invalid-feedback">
                @error('email')
                {{ $message }}
                @enderror
            </div>
        </div>
        <button type="submit" class="btn btn-outline-primary mt-2 w-100">Создать пользователя</button>
        <p class="text-center mt-2">Уже зарегестрированы? <a class="text-decoration-none" href="{{ route('login') }}">Войти</a>
        </p>
    </form>
@endsection
