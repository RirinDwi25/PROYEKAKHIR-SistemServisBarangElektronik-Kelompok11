@props(['title'=>null])
<article {{ $attributes->merge(['class'=>'bg-[#FFFFFF] rounded-2xl border border-slate-200/90 p-6 shadow-[0_1px_3px_rgba(15,23,42,0.05)]']) }}>
    @if($title)
        <h3 class="font-bold text-[#1E293B] text-lg mb-3">{{ $title }}</h3>
    @endif
    <div class="text-sm leading-relaxed text-slate-600">{{ $slot }}</div>
</article>