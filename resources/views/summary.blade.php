<section class="night rounded-2xl p-6 sm:p-8 space-y-5 num">
<div class="row"><span class="text-sm text-slate-200">{{$cycle->start_date->format('d/m')}} – {{$cycle->end_date->format('d/m/Y')}} · {{$cycle->cycle_type==='weekly'?'Mingguan':'Bulanan'}}</span>
<span @class(['tag','bad'=>$summary['status']!=='safe'])>{{$cycle->editable()?['safe'=>'Aman','warning'=>'Perlu hemat','over_budget'=>'Melebihi anggaran'][$summary['status']]:'Arsip'}}</span></div>
<div><p>{{$cycle->editable()?'Batas belanja harian':'Saldo akhir'}}</p>
<div class="text-4xl sm:text-5xl tracking-tight font-semibold mt-1">{{$cycle->money($cycle->editable()?max(0,$summary['daily_safe_budget']):$summary['balance'])}}</div></div>
<div><div class="row text-xs mb-2"><span>Terpakai {{$cycle->money($summary['total_expenses_in_cycle'])}}</span><span>dari {{$cycle->money($summary['spendable_amount'])}}</span></div>
<div class="rounded h-2 bg-white/20 overflow-hidden"><div class="h-full bg-[#f3ca83]" style="width:{{min(100,100*$summary['total_expenses_in_cycle']/max(0.01,$summary['spendable_amount']))}}%"></div></div></div>
@if($cycle->editable())
<div class="row"><div><p>Sisa saldo · {{$summary['remaining_days']}} hari</p><strong class="text-xl">{{$cycle->money($summary['balance'])}}</strong></div><a class="gold" href="/cycles/{{$cycle->id}}#catat">+ Catat pengeluaran</a></div>
@endif
</section>
