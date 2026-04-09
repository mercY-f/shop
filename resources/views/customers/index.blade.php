@extends('shop::layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Клиенты (Customers)</h2>
    <a href="#" class="btn btn-primary disabled">Добавить</a>
</div>

<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Имя</th>
                <th>Email</th>
                <th>Телефон</th>
                <th>Город / Страна</th>
            </tr>
        </thead>
        <tbody>
            @forelse($customers as $customer)
            <tr>
                <td>{{ $customer->id }}</td>
                <td>{{ $customer->name }}</td>
                <td><a href="mailto:{{ $customer->email }}">{{ $customer->email }}</a></td>
                <td>{{ $customer->phone ?? '—' }}</td>
                <td>{{ $customer->city ?? '—' }}, {{ $customer->country ?? '—' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">Нет клиентов</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">
    {{ $customers->links('pagination::bootstrap-5') }}
</div>
@endsection
