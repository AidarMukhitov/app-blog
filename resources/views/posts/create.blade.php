@extends('layouts.app')

@section('title', 'Новая статья')

@section('content')
    <h2>Создать новую статью</h2>

    <form action="{{ route('posts.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Категория</label>
            <select name="category_id" required>
                <option value="">Выберите категорию</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id') <div style="color: red;">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Заголовок</label>
            <input type="text" name="title" value="{{ old('title') }}" required>
            @error('title') <div style="color: red;">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Содержание</label>
            <textarea name="content" required>{{ old('content') }}</textarea>
            @error('content') <div style="color: red;">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-success">Сохранить</button>
        <a href="{{ route('posts.index') }}" class="btn">Отмена</a>
    </form>
@endsection