@extends('layout')
@section('title','Kiriman baru')
@section('content')
<form class="box" method="post" action="/cycles" x-data="{amount:null,bills:null,saving:null}">
@csrf
<h1>Kiriman baru</h1><p>Pilih periode yang masih berjalan. Hari pertama ikut dihitung.</p>
<div class="pair">
<label>Periode<select name="cycle_type"><option value="weekly">Mingguan · 7 hari</option><option value="monthly" @selected(old('cycle_type',auth()->user()->default_cycle_type)==='monthly')>Bulanan · 30 hari</option></select></label>
<label>Tanggal mulai<input name="start_date" type="date" max="{{today()->toDateString()}}" value="{{old('start_date',today()->toDateString())}}" required></label>
</div>
<label>Jumlah kiriman ({{auth()->user()->currency}})<input name="incoming_amount" type="number" step="0.01" min="0.01" required x-model.fill.number="amount" value="{{old('incoming_amount')}}" placeholder="Contoh 750000"></label>
<div class="pair">
<label>Tabungan<input type="number" step="0.01" name="savings_allocation" min="0" required value="{{old('savings_allocation',0)}}" x-model.fill.number="saving"></label>
<label>Tagihan tetap<input type="number" step="0.01" name="fixed_bills_allocation" min="0" required value="{{old('fixed_bills_allocation',0)}}" x-model.fill.number="bills"></label>
</div>
<div class="bg-slate-100 p-4 rounded-lg row"><span>Untuk kebutuhan harian</span><strong x-text="(amount-bills-saving).toLocaleString('id-ID')"></strong></div>
<button class="btn w-full">Mulai siklus</button></form>
@endsection
