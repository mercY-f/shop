@extends('shop::layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Поставщики (Suppliers)</h2>
    <a href="#" class="btn btn-primary disabled">Добавить</a>
</div>

<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Email</th>
                <th>Телефон</th>
                <th>Город / Страна</th>
            </tr>
        </thead>
        <tbody>
            @forelse($suppliers as $supplier)
            <tr>
                <td>{{ $supplier->id }}</td>
                <td>{{ $supplier->name }}</td>
                <td><a href="mailto:{{ $supplier->email }}">{{ $supplier->email }}</a></td>
                <td>{{ $supplier->phone ?? '—' }}</td>
                <td>{{ $supplier->city ?? '—' }}, {{ $supplier->country ?? '—' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">Нет поставщиков</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">
    {{ $suppliers->links('pagination::bootstrap-5') }}
</div>
@endsection
