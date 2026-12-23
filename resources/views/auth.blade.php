@extends('layout')
@section('title',$register?'Daftar':'Masuk')
@section('content')
<section class="grid md:grid-cols-2 rounded-3xl overflow-hidden border bg-white max-w-5xl mx-auto">
<div class="night p-7 sm:p-12 flex flex-col justify-between gap-6">
<div><p class="eyebrow !text-[#efca8c] mb-5">Ruang kuliah pribadi</p>
<h1>Uang saku cukup,<br>tugas tepat waktu.</h1>
<p class="mt-4">Hitung batas belanja dari kiriman terakhir dan lihat tugas yang paling dekat tenggatnya.</p></div>
<div class="hidden md:block">@include('art')</div>
</div>
<div class="p-7 sm:p-12 my-auto space-y-6">
@if(config('app.waiting_database'))
<h2 class="text-2xl">Pratinjau dashboard</h2>
<a href="/dashboard.jpg" target="_blank" rel="noopener" class="block"><img alt="Contoh dashboard dengan data simulasi" class="w-full rounded-lg border" src="/dashboard.jpg"><span class="link inline-block mt-2">Perbesar contoh tampilan</span></a>
<div role="status" class="bad p-4 rounded-lg">Pendaftaran dan login belum aktif. Aplikasi sedang menunggu koneksi MySQL.</div>
@else
<h2 class="text-2xl">{{$register?'Buat akun':'Selamat datang kembali'}}</h2>
<form method="post" class="space-y-4">@csrf
@if($register)<label>Nama lengkap<input name="name" autocomplete="name" required value="{{old('name')}}"></label>@endif
<label>Email<input type="email" name="email" required autocomplete="email" value="{{old('email')}}" placeholder="nama@kampus.ac.id"></label>
<label>Kata sandi<input type="password" name="password" required minlength="8" placeholder="Minimal 8 karakter" autocomplete="{{$register?'new-password':'current-password'}}"></label>
@if($register)<label>Ulangi kata sandi<input type="password" name="password_confirmation" required autocomplete="new-password"></label>@endif
<button class="btn w-full">{{$register?'Daftar':'Masuk'}}</button>
</form>
<p>{{$register?'Sudah punya akun?':'Belum punya akun?'}} <a class="link" href="{{$register?'/login':'/register'}}">{{$register?'Masuk':'Daftar sekarang'}}</a></p>
@endif
</div></section>
@endsection
