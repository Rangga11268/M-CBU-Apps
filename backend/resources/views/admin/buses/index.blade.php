@extends('admin.layouts.app')

@section('title', 'Armada Bus')

@section('content')
<div class="row row-cards">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Tambah Armada</h3></div>
            <form method="POST" action="{{ route('admin.buses.store') }}" class="card-body">
                @csrf
                <div class="mb-2">
                    <label class="form-label">Kode Lambung</label>
                    <input type="text" name="fleet_code" class="form-control" placeholder="CBU-03" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Plat Nomor</label>
                    <input type="text" name="plate_number" class="form-control" placeholder="D 7803 DD" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Brand</label>
                    <select name="operator_brand" class="form-select">
                        <option value="MGI">MGI</option>
                        <option value="CBU">CBU</option>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label">Kelas Bus</label>
                    <input type="text" name="bus_class" class="form-control" value="AC Bisnis 2-2" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Total Kursi</label>
                    <input type="number" name="total_seats" class="form-control" value="40" required>
                </div>
                <button type="submit" class="btn btn-amber w-100">Simpan Armada</button>
            </form>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr><th>Kode</th><th>Plat</th><th>Brand</th><th>Kelas</th><th>Kursi</th></tr>
                    </thead>
                    <tbody>
                        @foreach($buses as $bus)
                            <tr>
                                <td class="fw-bold">{{ $bus->fleet_code }}</td>
                                <td>{{ $bus->plate_number }}</td>
                                <td><span class="badge bg-azure-lt">{{ $bus->operator_brand }}</span></td>
                                <td>{{ $bus->bus_class }}</td>
                                <td>{{ $bus->total_seats }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
