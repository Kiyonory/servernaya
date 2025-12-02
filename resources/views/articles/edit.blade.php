@extends('layout')

@section('content')
    <h2>Изменение статьи</h2>
    
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <form action="/articles/{{$article->id}}/" method="post">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Название</label>
            <input name="title" type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" 
                value="{{ old('title', $article->title) }}" required>
            <!-- <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div> -->
        </div>
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Дата публикации</label>
            <input name="datePublic" type="date" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" 
                value="{{ old('datePublic', $article->datePublic) }}" required>
            <!-- <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div> -->
        </div>
        <div class="mb-3">
            <label for="exampleInputPassword1" class="form-label">Краткое описание</label>
            <input name="shortDesc" type="text" class="form-control" id="exampleInputPassword1" 
                value="{{ old('shortDesc', $article->shortDesc) }}">
        </div>
        <div class="mb-3">
            <label for="exampleInputPassword1" class="form-label">Полное описание</label>
            <textarea name="desc" class="form-control" required>{{ old('desc', $article->desc) }}</textarea>
        </div>
        <!-- <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="exampleCheck1">
            <label class="form-check-label" for="exampleCheck1">Check me out</label>
        </div> -->
        <button type="submit" class="btn btn-primary">Изменить</button>
    </form>
@endsection