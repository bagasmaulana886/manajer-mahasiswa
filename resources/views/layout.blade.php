<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title','Ruang harian') · Manajer Mahasiswa</title>
<link rel="stylesheet" href="/app.css"><script defer src="/alpine.js"></script>
</head>
<body>
<header class="bg-white border-b">
<div class="wrap flex items-center gap-4 py-4 flex-wrap">
<a href="/" class="flex items-center gap-3 text-lg tracking-tight">
<svg width="36" height="36" viewBox="0 0 36 36" aria-hidden="true"><rect width="36" height="36" rx="10" fill="#192f50"/><path d="M8 25V11l10 8 10-8v14" stroke="#f3ca83" stroke-width="3" fill="none"/><path d="M14 10l4 3 4-3" stroke="white" stroke-width="2" fill="none"/></svg>
Manajer Mahasiswa</a>
@auth
<nav class="flex text-[13px] sm:text-sm gap-2 sm:gap-5 order-last w-full sm:w-auto sm:order-none sm:ml-auto justify-between">
@foreach(['dashboard'=>'Hari ini','cycles.index'=>'Kiriman','tasks.create'=>'Tugas','profile.edit'=>'Profil'] as $route=>$label)
<a href="{{route($route)}}" @class(['py-2','border-b-2 border-[#bb8440]'=>request()->routeIs(explode('.',$route)[0].'*')||request()->routeIs($route)])>{{$label}}</a>
@endforeach
</nav>
<form action="/logout" method="post" class="ml-auto sm:ml-4">@csrf<button class="text-slate-500 text-xs">Keluar</button></form>
@endauth
</div></header>
<main class="wrap py-7 sm:py-10 space-y-6">
@if(session('message'))<div role="status" class="tag p-4">{{session('message')}}</div>@endif
@if($errors->any())<div class="bad rounded-lg p-4" role="alert">@foreach($errors->all() as $error)<div>{{$error}}</div>@endforeach</div>@endif
@yield('content')
</main>
</body></html>
