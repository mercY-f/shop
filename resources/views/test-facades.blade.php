@extends('shop::layouts.app')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3>Фасад CurrencyRate</h3>
            </div>
            <div class="card-body">
                <p>Курс EUR к {{ CurrencyRate::getBaseCurrency() }}: <strong>{{ CurrencyRate::get('EUR') }}</strong></p>
                <p>Конвертация 100 EUR -> {{ CurrencyRate::getBaseCurrency() }}: <strong>{{ CurrencyRate::convert(100, 'EUR') }}</strong></p>
                
                <hr>
                <h5>Все курсы:</h5>
                <pre style="max-height: 200px; overflow-y: scroll;">@json(CurrencyRate::getRates(), JSON_PRETTY_PRINT)</pre>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3>Фасад DeliveryCalculator</h3>
            </div>
            <div class="card-body">
                @php
                    $from = ['lat' => 50.4501, 'lng' => 30.5234]; // Kyiv
                    $to   = ['lat' => 49.8397, 'lng' => 24.0297]; // Lviv
                @endphp
                <p>Из: Киев ({{ $from['lat'] }}, {{ $from['lng'] }})</p>
                <p>В: Львов ({{ $to['lat'] }}, {{ $to['lng'] }})</p>
                
                <hr>
                <h5>Дефолтный метод:</h5>
                <pre>@json(DeliveryCalculator::calculate($from, $to), JSON_PRETTY_PRINT)</pre>

                <h5>Явный вызов Haversine:</h5>
                <pre>@json(DeliveryCalculator::via('haversine')->calculate($from, $to), JSON_PRETTY_PRINT)</pre>
            </div>
        </div>
    </div>
</div>
@endsection
