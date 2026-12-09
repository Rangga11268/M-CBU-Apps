@extends('admin.layouts.app')

@section('title', 'Jadwal Keberangkatan')

@section('content')
<div class="row row-cards">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Buat Jadwal</h3></div>
            <form method="POST" action="{{ route('admin.schedules.store') }}" class="card-body">
                @csrf
                <div class="mb-2">
                    <label class="form-label">Rute</label>
                    <select name="route_id" class="form-select">
                        @foreach($routes as $r)
                            <option value="{{ $r->id }}">{{ $r->origin_city }} → {{ $r->destination_city }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label">Armada</label>
                    <select name="bus_id" class="form-select">
                        @foreach($buses as $b)
                            <option value="{{ $b->id }}">{{ $b->fleet_code }} ({{ $b->bus_class }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label">Waktu Berangkat</label>
                    <input type="datetime-local" name="departure_at" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Harga (Rp)</label>
                    <input type="number" name="price" class="form-control" value="95000" required>
                </div>
                <button type="submit" class="btn btn-amber w-100">Simpan Jadwal</button>
            </form>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr><th>PO</th><th>Rute</th><th>Armada</th><th>Berangkat</th><th>Harga</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        @foreach($schedules as $s)
                            <tr>
                                <td>
                                    <span class="badge {{ $s->bus->operator_brand === 'MGI' ? 'bg-primary text-white' : 'bg-success text-white' }}">
                                        {{ $s->bus->operator_brand }}
                                    </span>
                                </td>
                                <td class="fw-bold">{{ $s->route->origin_city }} → {{ $s->route->destination_city }}</td>
                                <td>{{ $s->bus->fleet_code }}</td>
                                <td>{{ $s->departure_at->format('d M Y H:i') }}</td>
                                <td>Rp{{ number_format($s->price, 0, ',', '.') }}</td>
                                <td><span class="badge bg-green-lt">{{ $s->status }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer">{{ $schedules->links() }}</div>
        </div>
    </div>
</div>
@endsection
