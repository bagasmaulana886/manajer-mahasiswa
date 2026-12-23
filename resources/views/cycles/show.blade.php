@extends('layout')
@section('title','Rincian kiriman')
@section('content')
<div class="row"><h1>Rincian kiriman</h1><a href="/cycles" class="link">Riwayat</a></div>
<div class="grid lg:grid-cols-[1.4fr_1fr] gap-6">
<div class="space-y-5 min-w-0">
@include('summary')
<section class="panel row">
@foreach(['incoming_amount'=>'Kiriman','savings_allocation'=>'Tabungan','fixed_bills_allocation'=>'Tagihan'] as $k=>$name)
<div><p>{{$name}}</p><strong>{{$cycle->money($cycle->$k)}}</strong></div>
@endforeach
</section>
<section class="panel"><h2>Transaksi</h2>
@forelse($expenses as $expense)
<div class="line space-y-2">
@include('expense-row')
@if($cycle->editable())
<details><summary>Edit transaksi</summary>@include('expense-form',['entry'=>$expense])</details>
<form method="post" action="/expenses/{{$expense->id}}" onsubmit="return confirm('Hapus pengeluaran ini?')">@csrf @method('DELETE')<button class="text-red-800">Hapus</button></form>
@endif
</div>
@empty<p class="mt-3">Belum ada transaksi.</p>@endforelse
{{$expenses->links()}}</section>
</div>
<div class="space-y-5 min-w-0">
@if($cycle->editable())
<section id="catat" class="panel space-y-4"><h2>Catat pengeluaran</h2>@include('expense-form',['entry'=>null])</section>
<datalist id="categories"><option>Makan</option><option>Transportasi</option><option>Kuliah</option><option>Hiburan</option></datalist>
@endif
@include('categories')
@if($cycle->editable())
<form method="post" action="/cycles/{{$cycle->id}}/close" onsubmit="return confirm('Siklus akan diarsipkan dan tidak bisa diubah lagi. Lanjutkan?')">@csrf<button class="ghost">Tutup siklus</button></form>
@endif
</div></div>
@endsection
