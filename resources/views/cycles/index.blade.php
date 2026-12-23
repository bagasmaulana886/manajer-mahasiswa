@extends('layout')
@section('title','Riwayat kiriman')
@section('content')
<div class="row"><h1>Riwayat kiriman</h1>@unless(auth()->user()->activeCycle())<a href="/cycles/create" class="btn">+ Kiriman baru</a>@endunless</div>
<section class="panel">
@forelse($cycles as $cycle)
<a class="line row" href="/cycles/{{$cycle->id}}"><div><span class="tag">{{$cycle->editable()?'Aktif':'Arsip'}}</span><h2 class="mt-2">{{$cycle->start_date->format('d/m/Y')}} – {{$cycle->end_date->format('d/m/Y')}}</h2></div><div>Kiriman {{$cycle->money($cycle->incoming_amount)}}<p>Terpakai {{$cycle->money($cycle->expenses_sum_amount??0)}}</p></div></a>
@empty<p>Belum ada kiriman.</p>@endforelse
{{$cycles->links()}}</section>
@endsection
