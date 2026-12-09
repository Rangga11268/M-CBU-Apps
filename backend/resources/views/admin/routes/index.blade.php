@extends('admin.layouts.app')

@section('title', 'Rute & Titik Agen')

@section('content')
<div class="card">
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead>
                <tr><th>Asal</th><th>Tujuan</th><th>Durasi</th><th>Titik Naik / Turun</th></tr>
            </thead>
            <tbody>
                @foreach($routes as $route)
                    <tr>
                        <td class="fw-bold">{{ $route->origin_city }}</td>
                        <td class="fw-bold">{{ $route->destination_city }}</td>
                        <td>{{ $route->estimated_duration_minutes }} mnt</td>
                        <td class="text-muted small">{{ $route->stops->pluck('stop_name')->implode(' → ') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
