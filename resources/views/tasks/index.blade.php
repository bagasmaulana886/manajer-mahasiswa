@extends('layout')
@section('title','Jadwal tugas')
@section('content')
<div class="row"><h1>Jadwal tugas</h1><a href="/tasks/create" class="btn">+ Tambah tugas</a></div>
@php($labels=['todo'=>'Belum mulai','in_progress'=>'Dikerjakan','done'=>'Selesai'])
<div class="flex gap-3 flex-wrap">
@foreach([''=>'Semua']+$labels as $k=>$v)<a href="/tasks?status={{$k}}" class="{{request('status')==$k?'btn':'ghost'}}">{{$v}}</a>@endforeach
</div>
@forelse($tasks->getCollection()->groupBy('urgency') as $urgency=>$group)
<section class="panel"><h2>{{['overdue'=>'Terlambat','today'=>'Hari ini','upcoming'=>'Mendatang','done'=>'Selesai'][$urgency]}}</h2>
@foreach($group as $task)
<article class="line space-y-3">
@include('tasks.row')
<p>{{$labels[$task->status]}} · Prioritas {{['low'=>'rendah','medium'=>'sedang','high'=>'tinggi'][$task->priority]}} · {{(float)$task->estimated_hours}} jam</p>
<div class="flex gap-5">
<form method="post" action="/tasks/{{$task->id}}/toggle">@csrf @method('PATCH')<button class="link">{{$task->status==='done'?'Buka kembali':'Tandai selesai'}}</button></form>
<form method="post" action="/tasks/{{$task->id}}" onsubmit="return confirm('Hapus tugas ini?')">@csrf @method('DELETE')<button class="text-red-800">Hapus</button></form>
</div>
<details><summary>Edit tugas</summary>@include('tasks.form',['entry'=>$task])</details>
</article>
@endforeach</section>
@empty<div class="panel">Tidak ada tugas dalam daftar ini.</div>@endforelse
{{$tasks->links()}}
@endsection
