<?php
namespace App\Http\Controllers;
use App\Models\{Payment,ServiceOrder};
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
class PaymentController extends Controller {
 public function __construct(private PaymentService $payments) {}
 public function index(Request $r) {
  $d=$r->validate(['status'=>'nullable|in:unpaid,pending_verification,paid','q'=>'nullable|string|max:100']);
  $query=Payment::query()->whereHas('order',fn($q)=>$q->visibleTo($r->user()))->with('order.customer','order.device');
  if(filled($d['status']??null)) $query->where('status',$d['status']);
  if(filled($d['q']??null)) $query->where(fn($q)=>$q->whereLike('invoice_number','%'.$d['q'].'%')->orWhereHas('order',fn($o)=>$o->whereLike('ticket_number','%'.$d['q'].'%')));
  $payments=$query->latest('id')->paginate(15)->appends(array_diff_key($d,['page'=>true]));
  return response()->view('payments.index',compact('payments'))->header('Cache-Control','private, no-store');
 }
 private function data(Request $r,array $rules=[]): array {return $r->validate(['revision'=>'required|integer|min:0','amount'=>'prohibited','status'=>'prohibited','service_fee'=>'prohibited','spare_part_fee'=>'prohibited','paid_at'=>'prohibited','verified_by'=>'prohibited','proof_path'=>'prohibited']+$rules,['proof.required_unless'=>'Bukti transfer atau QRIS wajib diunggah.','proof.mimes'=>'Bukti harus JPG, PNG atau PDF.','proof.max'=>'Ukuran bukti maksimal 2 MB.']);}
 private function done(ServiceOrder $o,string $note) {return redirect()->route('payments.show',$o)->with('status',$note);}
 public function show(Request $r,ServiceOrder $order) {
  Gate::authorize('viewPayment',$order); $order->load(['customer','device','payment.verifier','payment.histories.actor']);
  return response()->view('payments.show',compact('order'))->header('Cache-Control','private, no-store');
 }
 public function bill(Request $r,ServiceOrder $order) { $this->payments->bill($r->user(),$order); return $this->done($order,'Tagihan tersedia.'); }
 public function submit(Request $r,ServiceOrder $order) {Gate::authorize('submitPayment',$order);$d=$this->data($r,['method'=>'required|in:cash,transfer,qris','proof'=>'required_unless:method,cash|nullable|file|mimes:jpg,jpeg,png,pdf|extensions:jpg,jpeg,png,pdf|max:2048']);$this->payments->submit($r->user(),$order,(int)$d['revision'],$d['method'],$r->file('proof'));return $this->done($order,'Pilihan pembayaran dicatat.');}
 public function verify(Request $r,ServiceOrder $order) {Gate::authorize('verifyPayment',$order);$d=$this->data($r,['decision'=>'required|in:cash,approve,reject','notes'=>'required|string|max:2000']);$this->payments->verify($r->user(),$order,(int)$d['revision'],$d['decision'],$d['notes']);return $this->done($order,'Pemeriksaan pembayaran tersimpan.');}
 public function correct(Request $r,ServiceOrder $order) {Gate::authorize('correctPayment',$order);$d=$this->data($r,['reason'=>'required|string|max:2000']);$this->payments->correct($r->user(),$order,(int)$d['revision'],$d['reason']);return $this->done($order,'Koreksi pembayaran tersimpan.');}
 public function deliver(Request $r,ServiceOrder $order) {Gate::authorize('deliver',$order);$d=$this->data($r,['notes'=>'required|string|max:2000']);$this->payments->deliver($r->user(),$order,(int)$d['revision'],$d['notes']);return $this->done($order,'Barang diserahkan; transaksi ditutup.');}
 public function proof(Request $r,ServiceOrder $order,string $proof) {
  Gate::authorize('viewPayment',$order); $p=$order->payment()->firstOrFail();
  // Old proofs only accessible to authorized admin for audit; current one to staff/owner/admin.
  abort_unless($p->proof_path===$proof || $r->user()->can('correctPayment',$order),404);
  $item=$p->proofs()->whereKey($proof)->firstOrFail();$bytes=base64_decode($item->content_base64,true);
  abort_if($bytes===false||strlen($bytes)!==$item->size||!hash_equals($item->sha256,hash('sha256',$bytes)),500,'Bukti tidak dapat dibaca.');
  return response($bytes,200,['Content-Type'=>'application/octet-stream','Content-Disposition'=>'attachment; filename="bukti-'. $item->id .'.'.match($item->mime){'image/jpeg'=>'jpg','image/png'=>'png',default=>'pdf'}.'"','Cache-Control'=>'private, no-store','X-Content-Type-Options'=>'nosniff']);
 }
 public function invoice(Request $r,ServiceOrder $order) {
  Gate::authorize('viewPayment',$order);$order->load(['customer','device','payment.verifier','latestEstimate.items','netUsages.sparePart','netUsages.estimateItem']);abort_unless($order->payment,404);
  return response()->view('payments.invoice',compact('order'))->header('Cache-Control','private, no-store');
 }
}
