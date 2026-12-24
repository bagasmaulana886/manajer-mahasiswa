<section class="panel"><h2 class="mb-4">Belanja per kategori</h2>
@forelse($summary['categories'] as $category=>$total)
<div class="mb-4"><div class="row mb-2"><span>{{$category}}</span><strong>{{$cycle->money($total)}}</strong></div>
<div class="h-2 rounded bg-slate-100"><div class="h-full rounded bg-[#d6ad28]" style="width:{{$total/$summary['total_expenses_in_cycle']*100}}%"></div></div></div>
@empty<p>Ringkasan muncul setelah ada transaksi.</p>@endforelse</section>
