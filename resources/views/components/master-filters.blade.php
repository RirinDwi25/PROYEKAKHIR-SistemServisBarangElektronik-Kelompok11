@props(['indexUrl','searchHint','sortOptions'])
<x-card class="mb-5">
<x-form :action="$indexUrl" method="GET" class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3 items-end">
 <x-input name="q" label="Pencarian" :value="request('q')" maxlength="100" :placeholder="$searchHint"/>
 {{ $slot }}
 <x-select name="sort" label="Urut berdasarkan" :options="$sortOptions" :value="request('sort',array_key_first($sortOptions))"/>
 <x-select name="direction" label="Arah" :options="['asc'=>'Menaik (A–Z)','desc'=>'Menurun (Z–A)']" :value="request('direction','asc')"/>
 <x-select name="per_page" label="Data per halaman" :options="[10=>'10',25=>'25',50=>'50']" :value="request('per_page',10)"/>
 <div class="flex gap-2"><x-button>Terapkan</x-button><x-button variant="secondary" :href="$indexUrl">Reset</x-button></div>
</x-form>
</x-card>
