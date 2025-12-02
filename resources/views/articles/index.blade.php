@extends('layout')

@section('content')
    <h2>Новости</h2>
    
    @if(session()->has('message'))
        <div class="alert alert-success" role="alert">
            {{session('message')}}
        </div>
    @endif
    
    <div class="mb-3">
        <a href="/articles/create" class="btn btn-primary">Создать новость</a>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th scope="col">Date</th>
                <th scope="col">Title</th>
                <th scope="col">ShortDesc</th>
                <th scope="col">Desc</th>
                <th scope="col">Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($articles as $article)
                <tr>
                    <th scope="row">{{ $article['datePublic'] }}</th>
                    <td><a href="articles/{{$article->id}}">{{ $article['title'] }}</a></td>
                    <td>{{ $article['shortDesc'] ?? '-' }}</td>
                    <td>{{ $article['desc'] }}</td>
                    <td>
                        <div class="btn-group" role="group">
                            <a href="/articles/{{$article->id}}/edit" class="btn btn-sm btn-primary">Изменить</a>
                            <form action="/articles/{{$article->id}}" method="post" class="d-inline">
                                @METHOD("DELETE")
                                @CSRF
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Вы уверены, что хотите удалить эту статью?')">Удалить</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="d-flex justify-content-center">
        {{ $articles->onEachSide(1)->links('pagination::bootstrap-5') }}
    </div>
@endsection