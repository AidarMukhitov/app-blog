@extends('layouts.app')

@section('title', $post->title)

@section('content')
    <div style="margin-bottom: 20px;">
        <a href="{{ route('posts.index') }}" class="btn">← Назад к списку</a>
        <a href="{{ route('posts.edit', $post) }}" class="btn btn-warning">Редактировать</a>
    </div>

    <h1>{{ $post->title }}</h1>
    <div style="color: #666; margin-bottom: 20px;">
        Категория: {{ $post->category->name }} | 
        Создано: {{ $post->created_at->format('d.m.Y H:i') }}
    </div>

    <div style="margin-bottom: 30px; line-height: 1.6;">
        {{ nl2br(e($post->content)) }}
    </div>

    <hr>

    <h3>Комментарии ({{ $post->comments->count() }})</h3>
    
    @foreach($post->comments as $comment)
        <div style="background: #f9f9f9; padding: 10px; margin-bottom: 10px; border-radius: 4px;">
            <strong>{{ $comment->author }}</strong> написал(а):
            <p style="margin-top: 5px;">{{ $comment->content }}</p>
            <small style="color: #999;">{{ $comment->created_at->diffForHumans() }}</small>
        </div>
    @endforeach
@endsection