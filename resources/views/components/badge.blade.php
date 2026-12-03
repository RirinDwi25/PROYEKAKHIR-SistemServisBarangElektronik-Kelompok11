@props(['tone'=>'neutral'])
@php($colors=match($tone){
    'success'=>'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/20',
    'warning'=>'bg-amber-50 text-amber-800 ring-1 ring-inset ring-amber-600/20',
    'danger'=>'bg-red-50 text-red-700 ring-1 ring-inset ring-red-600/20',
    'info'=>'bg-blue-50 text-[#2563EB] ring-1 ring-inset ring-blue-600/20',
    default=>'bg-slate-100 text-slate-600 ring-1 ring-inset ring-slate-500/15'
})
<span {{ $attributes->class(['inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold whitespace-nowrap',$colors]) }}>{{ $slot }}</span>