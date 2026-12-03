@props(['headings'=>[]])
<div class="overflow-x-auto border border-slate-300/80 rounded-2xl bg-[#FFFFFF] shadow-[0_2px_8px_rgba(15,23,42,0.06)]">
    <table class="min-w-full text-left text-sm">
        <thead class="bg-[#0F172A] text-xs uppercase tracking-wider text-slate-200">
            <tr>
                @foreach($headings as $heading)
                    <th scope="col" class="px-5 py-3.5 font-bold whitespace-nowrap">{{ $heading }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200/70 text-[#1E293B]">
            {{ $slot }}
        </tbody>
    </table>
</div>