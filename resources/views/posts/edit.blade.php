@extends('layouts.app')

@section('title', 'Редактировать статью')

@section('content')
    <h2>Редактировать статью</h2>

    <form action="{{ route('posts.update', $post) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Категория</label>
            <select name="category_id" required>
                <option value="">Выберите категорию</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id', $post->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id') <div style="color: red;">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Заголовок</label>
            <input type="text" name="title" value="{{ old('title', $post->title) }}" required>
            @error('title') <div style="color: red;">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Содержание</label>
            <textarea name="content" required>{{ old('content', $post->content) }}</textarea>
            @error('content') <div style="color: red;">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-success">Обновить</button>
        <a href="{{ route('posts.index') }}" class="btn">Отмена</a>
    </form>
@endsection