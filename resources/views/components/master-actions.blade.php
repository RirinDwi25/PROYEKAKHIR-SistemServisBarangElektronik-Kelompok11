@props(['record','resource'])
<div class="flex flex-wrap items-center gap-3 whitespace-nowrap">
 <a class="text-royal font-semibold hover:underline" href="{{ route('master.'.$resource.'.show',$record) }}">Detail</a>
 @can('update',$record)<a class="text-slate-700 font-semibold hover:underline" href="{{ route('master.'.$resource.'.edit',$record) }}">Edit</a>@endcan
</div>
