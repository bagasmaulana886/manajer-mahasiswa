<form method="post" action="{{$entry?'/expenses/'.$entry->id:'/cycles/'.$cycle->id.'/expenses'}}" class="space-y-4">
@csrf
@if($entry) @method('PUT') @endif
<label>Nominal ({{$cycle->currency}})<input type="number" name="amount" step="0.01" min="0.01" required value="{{$entry?->amount}}"></label>
<label>Kategori<input name="category" maxlength="60" list="categories" required value="{{$entry?->category}}" placeholder="Makan, transportasi, buku…"></label>
<label>Catatan (opsional)<input name="note" maxlength="500" value="{{$entry?->note}}"></label>
<label>Tanggal<input type="date" name="spent_on" min="{{$cycle->start_date->toDateString()}}" max="{{today()->toDateString()}}" value="{{($entry?->spent_on??today())->toDateString()}}" required></label>
<button class="btn">{{$entry?'Simpan perubahan':'Simpan pengeluaran'}}</button></form>
