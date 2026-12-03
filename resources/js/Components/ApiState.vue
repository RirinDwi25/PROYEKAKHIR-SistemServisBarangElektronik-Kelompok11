<script setup>
defineProps({loading:Boolean,error:String,empty:Boolean});
defineEmits(['retry']);
</script>
<template>
 <div v-if="loading" role="status" class="rounded-xl border bg-white p-8 text-center text-slate-500">Memuat data servis…</div>
 <div v-else-if="error" role="alert" class="rounded-xl border border-red-200 bg-red-50 p-4 text-red-800"><p>{{ error }}</p><button @click="$emit('retry')" class="mt-3 underline">Coba lagi</button> <a href="/login" class="ml-3 underline">Masuk kembali</a></div>
 <div v-else-if="empty" class="rounded-xl border bg-white p-8 text-center text-slate-500">Tidak ada transaksi yang sesuai.</div>
 <slot v-else/>
</template>
