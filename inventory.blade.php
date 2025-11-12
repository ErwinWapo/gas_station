@extends('layout')

@section('content')
    <div>
    <main class="flex-1" style="color:#111827">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-semibold" style="color:#111827">Fuel Inventory</h3>
                <div></div>
            </div>

            @if (session('status'))
                <div class="alert alert-success" style="color:#111827">{{ session('status') }}</div>
            @endif

            <div class="card bg-emerald-dark shadow-sm mb-3">
                <div class="card-body">
                    <form method="POST" action="{{ route('inventory.store') }}" class="grid grid-cols-12 gap-3 items-center">
                        @csrf
                        <div class="col-span-5">
                            <input type="text" name="fuel_type" class="input input-bordered w-full" placeholder="Fuel Type (e.g. Diesel)" required>
                        </div>
                        <div class="col-span-5">
                            <input type="number" name="tank_level" step="0.01" class="input input-bordered w-full" placeholder="Tank Level (Liters)" required>
                        </div>
                        <div class="col-span-2">
                            <button type="submit" class="btn btn-primary w-full">Add</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card bg-emerald-dark">
                <div class="card-body">
                    <div class="overflow-x-auto">
                        <table class="table w-full">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Fuel Type</th>
                                    <th>Tank Level (L)</th>
                                    <th>Last Updated</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $rows = $rows ?? (isset($inventories) && count($inventories) ? $inventories : \Illuminate\Support\Facades\DB::table('fuel_inventory')->orderByDesc('id')->get());
                                @endphp

                                @if($rows && count($rows) > 0)
                                    @foreach($rows as $row)
                                        <tr>
                                            <td>{{ $row->id }}</td>
                                            <td>{{ $row->fuel_type }}</td>
                                            <td>{{ $row->tank_level }} L</td>
                                            <td>{{ $row->last_updated ?? $row->created_at ?? '-' }}</td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr><td colspan="4" class="text-center" style="color:#374151">No fuel data available.</td></tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
@endsection
