@props(['type'=>'success'])
<div role="{{ $type==='danger'?'alert':'status' }}" {{ $attributes->class(['rounded-lg border px-4 py-3 text-sm',$type==='danger'?'bg-red-50 border-red-200 text-red-800':'bg-emerald-50 border-emerald-200 text-emerald-800']) }}>{{ $slot }}</div>
