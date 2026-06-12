@extends('layouts.app')

@section('title', 'Все статьи')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Все статьи</h2>
        <a href="{{ route('posts.create') }}" class="btn btn-success">+ Новая статья</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Категория</th>
                <th>Заголовок</th>
                <th>Дата создания</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach($posts as $post)
            <tr>
                <td>{{ $post->id }}</td>
                <td>{{ $post->category->name }}</td>
                <td>{{ $post->title }}</td>
                <td>{{ $post->created_at->format('d.m.Y H:i') }}</td>
                <td>
                    <a href="{{ route('posts.show', $post) }}" class="btn" style="background: #3498db;">Просмотр</a>
                    <a href="{{ route('posts.edit', $post) }}" class="btn btn-warning">Редактировать</a>
                    <form action="{{ route('posts.destroy', $post) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Удалить статью?')">Удалить</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 20px;">
        {{ $posts->links() }}
    </div>
@endsection