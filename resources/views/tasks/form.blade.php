<form method="post" action="{{$entry?'/tasks/'.$entry->id:'/tasks'}}" class="space-y-4 mt-4">@csrf
@if($entry) @method('PUT') @endif
<label>Judul tugas<input name="title" required maxlength="150" value="{{old('title',$entry?->title)}}" placeholder="Contoh Laporan praktikum"></label>
<label>Mata kuliah atau proyek<input name="course" required maxlength="100" value="{{old('course',$entry?->course)}}"></label>
<div class="pair">
<label>Prioritas<select name="priority">@foreach(['medium'=>'Sedang','high'=>'Tinggi','low'=>'Rendah'] as $k=>$v)<option value="{{$k}}" @selected(old('priority',$entry?->priority)===$k)>{{$v}}</option>@endforeach</select></label>
<label>Estimasi jam<input type="number" min="0.01" step="0.01" max="9999" name="estimated_hours" value="{{old('estimated_hours',$entry?->estimated_hours??1)}}" required></label>
<label>Tenggat (WIB)<input type="datetime-local" name="due_at" required value="{{old('due_at',$entry?->due_at?->format('Y-m-d\TH:i'))}}"></label>
<label>Status<select name="status">@foreach(['todo'=>'Belum mulai','in_progress'=>'Dikerjakan','done'=>'Selesai'] as $k=>$v)<option value="{{$k}}" @selected(old('status',$entry?->status)===$k)>{{$v}}</option>@endforeach</select></label>
</div><button class="btn">Simpan tugas</button>
</form>
