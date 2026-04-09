@extends('shop::layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Категории (Categories)</h2>
    <a href="#" class="btn btn-primary disabled">Добавить категорию</a>
</div>

<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Slug</th>
                <th>Родительская категория</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $category)
            <tr>
                <td>{{ $category->id }}</td>
                <td><strong>{{ $category->name }}</strong></td>
                <td><code>{{ $category->slug }}</code></td>
                <td>{{ $category->parent->name ?? '—' }}</td>
                <td>
                    <a href="#" class="btn btn-sm btn-outline-info">Просмотр</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">Нет категорий</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">
    {{ $categories->links('pagination::bootstrap-5') }}
</div>
@endsection
