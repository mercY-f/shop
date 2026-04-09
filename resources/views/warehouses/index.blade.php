@extends('shop::layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Склады (Warehouses)</h2>
    <a href="#" class="btn btn-primary disabled">Добавить склад</a>
</div>

<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Город / Страна</th>
                <th>Адрес</th>
                <th>Координаты (GPS)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($warehouses as $warehouse)
            <tr>
                <td>{{ $warehouse->id }}</td>
                <td><strong>{{ $warehouse->name }}</strong></td>
                <td>{{ $warehouse->city }}, {{ $warehouse->country }}</td>
                <td>{{ $warehouse->address }}</td>
                <td>
                    @if($warehouse->latitude && $warehouse->longitude)
                        <code>{{ $warehouse->latitude }}, {{ $warehouse->longitude }}</code>
                    @else
                        —
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">Нет складов</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">
    {{ $warehouses->links('pagination::bootstrap-5') }}
</div>
@endsection
