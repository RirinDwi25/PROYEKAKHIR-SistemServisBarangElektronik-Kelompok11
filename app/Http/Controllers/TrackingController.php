<?php
namespace App\Http\Controllers;
use App\Enums\ServiceStatus;
use App\Models\ServiceOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
class TrackingController extends Controller {
 public function index() { return $this->page(); }
 public function lookup(Request $request) {
  // Never redirect or flash submitted tracking secrets, and do not reveal whether the ticket exists.
  $valid=Validator::make($request->only(['ticket_number','tracking_code']),['ticket_number'=>'required|string|max:80','tracking_code'=>['required','string','regex:/^[a-f0-9]{64}$/D']]);
  if ($valid->fails()) return $this->page(null,'Nomor tiket atau kode tracking tidak valid.',422);
  $data=$valid->validated(); $order=ServiceOrder::where('ticket_number',$data['ticket_number'])->first();
  $hash=hash('sha256',$data['tracking_code']); $matches=hash_equals($order?->tracking_token_hash??str_repeat('0',64),$hash);
  if (!$order || !$order->tracking_token_hash || !$matches) return $this->page(null,'Nomor tiket atau kode tracking tidak valid.',422);
  // Only expose ticket, public status and status dates; no names, device details, diagnosis, notes, or finances.
  $timeline=$order->statusHistories()->where(fn($q)=>$q->whereNull('old_status')->orWhereColumn('old_status','!=','new_status'))->orderBy('id')->get(['new_status','created_at'])->map(fn($h)=>['status'=>ServiceStatus::labels()[$h->new_status]??$h->new_status,'at'=>$h->created_at->format('d/m/Y H:i')]);
  return $this->page(['ticket'=>$order->ticket_number,'status'=>ServiceStatus::labels()[$order->status]??$order->status,'timeline'=>$timeline]);
 }
 private function page(?array $result=null,?string $error=null,int $status=200) { return response()->view('service-orders.tracking',compact('result','error'),$status)->header('Cache-Control','private, no-store')->header('Referrer-Policy','no-referrer'); }
}
