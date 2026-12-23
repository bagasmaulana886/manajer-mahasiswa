@extends('layout')
@section('title','Hari ini')
@section('content')
<div class="row"><div><p class="eyebrow mb-2">{{now()->locale('id')->isoFormat('dddd, D MMMM YYYY')}} · WIB</p><h1>Halo, {{str(auth()->user()->name)->before(' ')}}.</h1></div>
<a class="ghost" href="/tasks/create">+ Tambah tugas</a></div>
<div class="grid lg:grid-cols-[1.4fr_1fr] gap-6 items-start">
<div class="space-y-6 min-w-0">
@if($cycle)
@include('summary')
<section class="panel">
<div class="row mb-3"><h2>Pengeluaran terbaru</h2><a class="link" href="/cycles/{{$cycle->id}}">Lihat rincian</a></div>
@forelse($cycle->expenses()->latest('spent_on')->latest('id')->limit(4)->get() as $expense)
@include('expense-row')
@empty<p>Belum ada pengeluaran pada siklus ini.</p>@endforelse
</section>
@else
<section class="night rounded-2xl p-8 space-y-5"><h2>Belum ada siklus aktif</h2><p>Masukkan jumlah kiriman, lalu sisihkan tabungan dan tagihan untuk menghitung jatah harian.</p><a class="gold" href="/cycles/create">Mulai siklus</a></section>
@endif
</div>
<div class="space-y-6 min-w-0">
<section class="panel"><div class="row mb-3"><h2>Tenggat terdekat</h2><a class="link" href="/tasks">Semua tugas</a></div>
@forelse($tasks as $task)<a href="/tasks" class="block line">@include('tasks.row')</a>@empty<p>Belum ada tugas yang harus dikerjakan.</p>@endforelse
</section>
@if($cycle)@include('categories')@endif
</div>
</div>
@endsection
