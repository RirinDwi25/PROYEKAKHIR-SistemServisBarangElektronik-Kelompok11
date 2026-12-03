// Pure helpers; actual permission and status decisions belong to the server.
export function listPath(filters, perPage = 10) {
    const params = new URLSearchParams({page:String(filters.page || 1),per_page:String(perPage)});
    if (filters.q) params.set('q', filters.q);
    if (filters.status) params.set('status', filters.status);
    return `/service-orders?${params}`;
}
export const columns = [
    {name:'Penerimaan', statuses:['received','pending']},
    {name:'Diagnosis', statuses:['diagnosing']},
    {name:'Persetujuan', statuses:['awaiting_approval','approved']},
    {name:'Pengerjaan', statuses:['in_progress']},
    {name:'Selesai / ditutup', statuses:['completed','delivered','cancelled']},
];
export function groupOrders(orders) {
    return columns.map(column => ({...column, orders:orders.filter(order => column.statuses.includes(order.status))}));
}
export function workActions(order) {
    if (!order.can_work) return [];
    return ({received:[{key:'begin_diagnosis',label:'Mulai diagnosis',notes:false}],approved:[{key:'start',label:'Mulai / lanjutkan perbaikan',notes:false}],in_progress:[{key:'progress',label:'Catat progres',notes:true},{key:'complete',label:'Selesaikan servis',notes:true}]})[order.status] || [];
}
export function dateText(value) {
    if (!value) return '—';
    const date = new Date(value);
    return Number.isNaN(date.getTime()) ? '—' : date.toLocaleString('id-ID',{dateStyle:'medium',timeStyle:'short'});
}
