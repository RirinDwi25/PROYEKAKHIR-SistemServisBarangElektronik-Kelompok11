<script setup>
import { computed } from 'vue';
const props=defineProps({status:String,labels:Object});
const tone=computed(()=>['completed','delivered'].includes(props.status)?'bg-emerald-100 text-emerald-800':props.status==='cancelled'?'bg-red-100 text-red-800':['diagnosing','awaiting_approval'].includes(props.status)?'bg-amber-100 text-amber-800':'bg-blue-100 text-blue-800');
</script>
<template><span class="inline-flex rounded-md px-2 py-1 text-xs font-semibold" :class="tone">{{ labels[status] || status }}</span></template>
