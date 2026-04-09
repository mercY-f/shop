@extends('shop::layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Товары (Products)</h2>
    <a href="#" class="btn btn-primary disabled">Добавить товар</a>
</div>

<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Категория</th>
                <th>Поставщик</th>
                <th>Цена</th>
                <th>Остаток</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->category->name ?? '—' }}</td>
                <td>{{ $product->supplier->name ?? '—' }}</td>
                <td>{{ $product->price }} $</td>
                <td>
                    @if($product->stock_qty > 0)
                        <span class="badge bg-success">{{ $product->stock_qty }} шт.</span>
                    @else
                        <span class="badge bg-danger">Нет в наличии</span>
                    @endif
                </td>
                <td>
                    <a href="#" class="btn btn-sm btn-outline-info">Просмотр</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Нет товаров</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">
    {{ $products->links('pagination::bootstrap-5') }}
</div>
@endsection
