import { ref, watch, onUnmounted } from 'vue';
import { api, describeError } from './api.js';
import { listPath } from './logic.js';
export function useOrders(props, perPage=10) {
    const orders=ref([]), meta=ref(null), loading=ref(false), error=ref('');
    let seq=0;
    async function load() {
        const ticket=++seq;
        orders.value=[]; meta.value=null; loading.value=true; error.value='';
        try {
            const result=await api(listPath(props.filters,perPage));
            if(ticket===seq) { orders.value=result.data; meta.value=result.meta; }
        } catch(e) { if(ticket===seq) error.value=describeError(e); }
        finally { if(ticket===seq) loading.value=false; }
    }
    watch(()=>props.filters,load,{immediate:true,deep:true});
    onUnmounted(()=>{seq++;});
    return {orders,meta,loading,error,load};
}
