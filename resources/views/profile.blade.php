@extends('layout')
@section('title','Profil')
@section('content')
@php($u=auth()->user())
<form method="post" class="box">@csrf @method('PUT')
<h1>Profil saya</h1>
<label>Nama<input name="name" required value="{{old('name',$u->name)}}"></label>
<label>Email<input type="email" name="email" required value="{{old('email',$u->email)}}"></label>
<div class="pair">
<label>Mata uang siklus baru<select name="currency">@foreach(['IDR','USD','SGD','MYR'] as $v)<option @selected($u->currency===$v)>{{$v}}</option>@endforeach</select></label>
<label>Siklus pilihan<select name="default_cycle_type"><option value="weekly">Mingguan</option><option value="monthly" @selected($u->default_cycle_type==='monthly')>Bulanan</option></select></label>
</div>
<details class="space-y-4"><summary>Ubah kata sandi</summary>
<label>Kata sandi saat ini<input type="password" name="current_password"></label>
<label>Kata sandi baru<input type="password" name="password" minlength="8"></label>
<label>Ulangi kata sandi baru<input type="password" name="password_confirmation"></label></details>
<button class="btn">Simpan profil</button></form>
@endsection
