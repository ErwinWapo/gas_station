@extends('layout')

@section('content')
    <div class="rfv-container">
        @auth
            @include('components.sidebar')
        @endauth

        <main class="rfv-main">
            <header class="mb-4">
                <h1 class="text-2xl font-bold">Welcome back, {{ Auth::user()->name ?? 'Operator' }}</h1>
                <p class="text-sm" style="opacity:.85">Dashboard overview</p>
            </header>

            <section class="grid-stats" aria-label="Key metrics">
                <div class="stat-card" role="region" aria-labelledby="total-sales">
                    <h3 id="total-sales" class="text-sm">Total Sales</h3>
                    <div class="text-2xl font-bold">₱ {{ number_format($totalSales ?? 0,2) }}</div>
                </div>
                <div class="stat-card" role="region" aria-labelledby="fuel-stocks">
                    <h3 id="fuel-stocks" class="text-sm">Fuel Stocks</h3>
                    <div class="text-2xl font-bold">{{ $fuelStockLiters ?? 0 }} L</div>
                </div>
                <div class="stat-card" role="region" aria-labelledby="active-users">
                    <h3 id="active-users" class="text-sm">Active Users</h3>
                    <div class="text-2xl font-bold">{{ $activeUsers ?? 0 }}</div>
                </div>
            </section>
        </main>
    </div>

@endsection