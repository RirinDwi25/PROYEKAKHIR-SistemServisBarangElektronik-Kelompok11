<?php
namespace App\Http\Controllers;
use App\Enums\ServiceStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Carbon\CarbonImmutable;
class ReportController extends Controller {
 private const TYPES=['transactions'=>'Transaksi servis','revenue'=>'Pendapatan','inventory'=>'Persediaan dan mutasi','usage'=>'Pemakaian spare part','technicians'=>'Performa teknisi'];
 public function index(Request $r) {
  \Illuminate\Support\Facades\Gate::authorize('access-reports');
  $type=$r->validate(['type'=>['nullable',Rule::in(array_keys(self::TYPES))]])['type']??'transactions';
  $statuses=match($type){'transactions','technicians','revenue'=>ServiceStatus::labels(),'inventory'=>['active'=>'Aktif','inactive'=>'Nonaktif','low'=>'Stok minimum','out'=>'Habis'],'usage'=>['used'=>'Terpakai (belum kembali)','returned'=>'Dikembalikan']};
  $f=$r->validate(['from'=>'nullable|date_format:Y-m-d','to'=>'nullable|date_format:Y-m-d','status'=>['nullable',Rule::in(array_keys($statuses))],'format'=>'nullable|in:csv,print']);
  $from=CarbonImmutable::parse($f['from']??now()->startOfMonth()->toDateString())->startOfDay();
  $to=CarbonImmutable::parse($f['to']??now()->toDateString())->startOfDay();
  if($from->greaterThan($to)||$from->diffInDays($to)>366) throw \Illuminate\Validation\ValidationException::withMessages(['to'=>'Pilih periode berurutan, maksimal 367 hari kalender.']);
  $until=$to->addDay();$status=$f['status']??null;
  $period=fn($q,$col)=>$q->where($col,'>=',$from)->where($col,'<',$until);
  $summary=[];
  switch($type){
   case 'transactions':
    $q=$period(DB::table('service_orders as o')->join('customers as c','c.id','=','o.customer_id')->join('electronic_devices as d','d.id','=','o.device_id')->leftJoin('users as u','u.id','=','o.technician_id')->leftJoin('payments as p','p.service_order_id','=','o.id'),'o.created_at');
    if($status) $q->where('o.status',$status);
    $summary=['Jumlah transaksi'=>(clone $q)->count(),'Total tagihan (Rp)'=>(clone $q)->sum('p.amount')];
    $query=$q->select('o.ticket_number','o.created_at','c.name as customer','d.brand','d.model','u.name as technician','o.status','p.status as payment_status','p.amount')->orderBy('o.created_at')->orderBy('o.id');
    $headings=['Tiket','Tanggal pengajuan','Pelanggan','Merek','Model','Teknisi','Status servis','Status bayar','Tagihan (Rp)'];$fields=['ticket_number','created_at','customer','brand','model','technician','status','payment_status','amount'];$note='Periode berdasarkan tanggal pengajuan.';break;
   case 'revenue':
    $q=$period(DB::table('payments as p')->join('service_orders as o','o.id','=','p.service_order_id')->where('p.status','paid'),'p.paid_at');if($status)$q->where('o.status',$status);
    $summary=['Pembayaran lunas'=>(clone $q)->count(),'Pendapatan (Rp)'=>(clone $q)->sum('p.amount'),'Jasa (Rp)'=>(clone $q)->sum('p.service_fee'),'Spare part (Rp)'=>(clone $q)->sum('p.spare_part_fee')];
    $query=$q->select('p.invoice_number','o.ticket_number','p.paid_at','p.method','o.status','p.service_fee','p.spare_part_fee','p.amount')->orderBy('p.paid_at')->orderBy('p.id');$headings=['Invoice','Tiket','Tanggal lunas','Metode','Status servis','Jasa (Rp)','Spare part (Rp)','Total (Rp)'];$fields=['invoice_number','ticket_number','paid_at','method','status','service_fee','spare_part_fee','amount'];$note='Hanya pembayaran berstatus paid saat laporan diakses; tanggal pelunasan dalam periode. Koreksi mengubah pendapatan saat ini; bukan buku kas historis.';break;
   case 'inventory':
    $moves=$period(DB::table('stock_movements'),'created_at')->select('spare_part_id')->selectRaw("SUM(CASE WHEN type = 'in' THEN quantity ELSE 0 END) as qty_in, SUM(CASE WHEN type = 'out' THEN quantity ELSE 0 END) as qty_out, SUM(CASE WHEN type = 'return' THEN quantity ELSE 0 END) as qty_return")->groupBy('spare_part_id');
    $q=DB::table('spare_parts as s')->leftJoinSub($moves,'m',fn($join)=>$join->on('m.spare_part_id','=','s.id'));
    match($status){'active'=>$q->where('s.is_active',true),'inactive'=>$q->where('s.is_active',false),'low'=>$q->whereColumn('s.stock','<=','s.minimum_stock'),'out'=>$q->where('s.stock',0),default=>null};
    $summary=['Jenis komponen'=>(clone $q)->count(),'Total stok saat ini'=>(clone $q)->sum('s.stock'),'Masuk dalam periode'=>(clone $q)->sum('m.qty_in'),'Keluar dalam periode'=>(clone $q)->sum('m.qty_out'),'Kembali dalam periode'=>(clone $q)->sum('m.qty_return')];
    $query=$q->select('s.code','s.name','s.stock','s.minimum_stock','s.purchase_price','s.selling_price')->selectRaw("CASE WHEN s.is_active THEN 'Aktif' ELSE 'Nonaktif' END as active, COALESCE(m.qty_in,0) as qty_in, COALESCE(m.qty_out,0) as qty_out, COALESCE(m.qty_return,0) as qty_return")->orderBy('s.code')->orderBy('s.id');
    $headings=['Kode','Nama','Stok saat ini','Minimum','Harga beli (Rp)','Harga jual (Rp)','Status','Masuk','Keluar','Kembali'];$fields=['code','name','stock','minimum_stock','purchase_price','selling_price','active','qty_in','qty_out','qty_return'];$note='Stok dan status adalah snapshot sekarang, bukan saldo akhir historis. Kolom masuk, keluar dan kembali dibatasi periode mutasi.';break;
   case 'usage':
    $q=$period(DB::table('service_spare_parts as x')->join('spare_parts as s','s.id','=','x.spare_part_id')->join('service_orders as o','o.id','=','x.service_order_id')->leftJoin('users as u','u.id','=','x.recorded_by'),'x.created_at');
    if($status==='used')$q->whereNull('x.returned_at');elseif($status==='returned')$q->whereNotNull('x.returned_at');
    $summary=['Catatan'=>(clone $q)->count(),'Jumlah tercatat'=>(clone $q)->sum('x.quantity'),'Pemakaian bersih (unit)'=>(clone $q)->whereNull('x.returned_at')->sum('x.quantity')];
    $query=$q->select('o.ticket_number','s.code','s.name','x.created_at','x.quantity','x.unit_price','x.returned_at','u.name as actor')->selectRaw('CASE WHEN x.returned_at IS NULL THEN x.quantity*x.unit_price ELSE 0 END as net_amount')->orderBy('x.created_at')->orderBy('x.id');
    $headings=['Tiket','Kode','Nama','Tanggal pakai','Qty','Harga snapshot (Rp)','Dikembalikan pada','Petugas','Nilai bersih (Rp)'];$fields=['ticket_number','code','name','created_at','quantity','unit_price','returned_at','actor','net_amount'];$note='Periode berdasarkan tanggal pemakaian. Status pengembalian dan nilai bersih mencerminkan kondisi sekarang.';break;
   case 'technicians':
    $q=$period(DB::table('service_orders as o')->join('users as u','u.id','=','o.technician_id'),'o.created_at');if($status)$q->where('o.status',$status);
    $summary=['Total pekerjaan'=>(clone $q)->count(),'Selesai / diserahkan'=>(clone $q)->whereIn('o.status',['completed','delivered'])->count()];
    $query=$q->select('u.id','u.name')->selectRaw("COUNT(*) as total, SUM(CASE WHEN o.status IN ('received','diagnosing','awaiting_approval','approved','in_progress') THEN 1 ELSE 0 END) as active_jobs, SUM(CASE WHEN o.status IN ('completed','delivered') THEN 1 ELSE 0 END) as finished, SUM(CASE WHEN o.status = 'cancelled' THEN 1 ELSE 0 END) as cancelled")->groupBy('u.id','u.name')->orderBy('u.name')->orderBy('u.id');
    $headings=['ID teknisi','Teknisi','Jumlah pekerjaan','Aktif','Selesai / diserahkan','Batal'];$fields=['id','name','total','active_jobs','finished','cancelled'];$note='Berdasarkan tanggal pengajuan dan penugasan teknisi terakhir, bukan jam kerja atau riwayat seluruh penugasan. Teknisi tanpa pekerjaan tidak muncul.';break;
  }
  $map=fn($row)=>array_map(fn($key)=>$row->$key??'—',$fields);
  if(($f['format']??null)==='csv') {
   return response()->streamDownload(function()use($query,$headings,$map){$out=fopen('php://output','w');fwrite($out,"\xEF\xBB\xBF");fputcsv($out,$headings,',','"','');foreach($query->lazy(500) as $row)fputcsv($out,array_map([self::class,'safeCell'],$map($row)),',','"','');fclose($out);},'servicehub-'.$type.'-'.$from->toDateString().'-'.$to->toDateString().'.csv',['Content-Type'=>'text/csv; charset=UTF-8','Cache-Control'=>'private, no-store']);
  }
  $print=($f['format']??null)==='print';$rows=$print?$query->limit(1000)->get():$query->paginate(20)->appends(['type'=>$type,'from'=>$from->toDateString(),'to'=>$to->toDateString(),'status'=>$status]);
  $types=self::TYPES;$filter=['type'=>$type,'from'=>$from->toDateString(),'to'=>$to->toDateString(),'status'=>$status];
  return response()->view('reports.index',compact('types','type','statuses','filter','summary','headings','rows','map','note','print'))->header('Cache-Control','private, no-store');
 }
 public static function safeCell(mixed $value): string { $s=(string)$value; return preg_match('/^[\s\x{FEFF}]*[=+@\-]|^[\t\r\n]/u',$s)?"'".$s:$s; }
}
