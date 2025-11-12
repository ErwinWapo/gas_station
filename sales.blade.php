@extends('layout')

@section('content')
    <div>
        <main class="flex-1" style="color:#111827">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-semibold" style="color:#111827">Sales</h3>
                <div>
                    <a href="{{ route('sales.create') }}" class="btn btn-primary btn-sm">New Sale</a>
                </div>
            </div>

            <div class="card bg-emerald-dark shadow-sm mb-3">
                <div class="card-body">
                    @if(isset($sales) && count($sales) > 0)
                        <div class="overflow-x-auto">
                            <table class="table w-full">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Amount</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($sales as $sale)
                                        <tr>
                                            <td>{{ $sale->id }}</td>
                                            <td>{{ $sale->amount ?? '-' }}</td>
                                            <td>{{ $sale->created_at ?? '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted" style="color:#374151">No sales found.</p>
                    @endif
                </div>
            </div>
        </main>
    </div>
@endsection
