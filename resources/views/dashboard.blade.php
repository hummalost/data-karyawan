@extends('layout')
@section('content')
<h2 class="mb-4">Dashboard</h2>
<div class="row">
    <div class="col-md-4">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <h5 class="card-title">Total Karyawan</h5>
                <p class="card-text display-4">{{ $totalKaryawan }}</p>
            </div>
        </div>
    </div>
</div>
<h4 class="mt-4">Jumlah Karyawan per Departemen</h4>
<div class="row">
    @foreach($stats as $stat)
    <div class="col-md-3">
        <div class="card text-center mb-3">
            <div class="card-body">
                <h5 class="card-title">{{ $stat->departemen }}</h5>
                <p class="card-text display-6">{{ $stat->total }} Orang</p>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection