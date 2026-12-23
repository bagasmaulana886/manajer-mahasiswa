@extends('layout')
@section('title','Tambah tugas')
@section('content')
<section class="box">
<div class="row"><h1>Tambah tugas</h1><a href="/tasks" class="link">Lihat jadwal</a></div>
@include('tasks.form',['entry'=>null])
</section>
@endsection
