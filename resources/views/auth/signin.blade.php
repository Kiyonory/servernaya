@extends('layout')

@section('content')
    <h2>Регистрация</h2>
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="/signin" method="post">
        @csrf
        <div class="mb-3">
            <label for="signinName" class="form-label">Имя</label>
            <input name="name" type="text" class="form-control" id="signinName" value="{{ old('name') }}" required>
        </div>
        <div class="mb-3">
            <label for="signinEmail" class="form-label">Почта</label>
            <input name="email" type="email" class="form-control" id="signinEmail" value="{{ old('email') }}" required>
        </div>
        <div class="mb-3">
            <label for="signinPassword" class="form-label">Пароль</label>
            <input name="password" type="password" class="form-control" id="signinPassword" required>
        </div>
        <button type="submit" class="btn btn-primary">Зарегистрироваться</button>
    </form>
@endsection


