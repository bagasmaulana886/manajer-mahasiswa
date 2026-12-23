<div class="row"><strong class="text-base">{{$task->title}}</strong><span @class(['tag','bad'=>$task->urgency==='overdue'])>{{$task->time_left}}</span></div>
<p class="mt-1">{{$task->course}} · {{$task->due_at->locale('id')->isoFormat('D MMM YYYY, HH.mm')}} WIB</p>
