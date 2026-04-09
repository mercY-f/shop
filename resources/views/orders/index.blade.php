@extends('shop::layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Заказы (Orders)</h2>
    <a href="#" class="btn btn-primary disabled">Новый заказ</a>
</div>

<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Клиент</th>
                <th>Склад отгрузки</th>
                <th>Статус</th>
                <th>Сумма (без доставки)</th>
                <th>Доставка</th>
                <th>Валюта</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            <tr>
                <td>#{{ $order->id }}</td>
                <td>{{ $order->customer->name ?? '—' }}</td>
                <td>{{ $order->warehouse->name ?? '—' }}</td>
                <td>
                    @php
                        $badgeClass = match($order->status) {
                            'pending' => 'bg-warning text-dark',
                            'processing' => 'bg-info text-dark',
                            'shipped' => 'bg-primary',
                            'delivered' => 'bg-success',
                            'cancelled' => 'bg-danger',
                            default => 'bg-secondary'
                        };
                    @endphp
                    <span class="badge {{ $badgeClass }}">{{ ucfirst($order->status) }}</span>
                </td>
                <td>{{ $order->total_amount }}</td>
                <td>{{ $order->delivery_cost }}</td>
                <td><strong>{{ $order->currency }}</strong></td>
                <td>
                    <a href="#" class="btn btn-sm btn-outline-info">Просмотр</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center">Нет заказов</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">
    {{ $orders->links('pagination::bootstrap-5') }}
</div>
@endsection
