<?php
namespace App\Services;
use App\Enums\StockMath;
use App\Models\{User,SparePart,ServiceOrder,ServiceSparePart,StockMovement};
use Illuminate\Support\Facades\{DB,Gate};
use Illuminate\Validation\ValidationException;
class InventoryService {
 private function fail(string $message,string $field='quantity'): never { throw ValidationException::withMessages([$field=>$message]); }
 private function user(User $actor): User { return User::query()->lockForUpdate()->findOrFail($actor->id); }
 private function move(SparePart $p,User $u,string $type,int $qty,string $notes,?int $usage=null,?string $reference=null): StockMovement {
  $before=$p->stock;
  try { $after=StockMath::after($before,$qty,$type); } catch(\DomainException $e) { $this->fail($e->getMessage()); }
  $p->stock=$after; $p->save();
  return $p->movements()->create(['type'=>$type,'quantity'=>$qty,'stock_before'=>$before,'stock_after'=>$after,'created_by'=>$u->id,'notes'=>$notes,'service_spare_part_id'=>$usage,'request_reference'=>$reference]);
 }
 public function adjust(User $actor,SparePart $part,array $d): void {
  DB::transaction(function()use($actor,$part,$d){
   $u=$this->user($actor); $p=SparePart::query()->lockForUpdate()->findOrFail($part->id); Gate::forUser($u)->authorize('adjust',$p);
   $d['reference']=strtolower($d['reference']);
   $existing=$p->movements()->where('request_reference',$d['reference'])->first();
   if ($existing) { if ($existing->type!==$d['type'] || $existing->quantity!==(int)$d['quantity'] || (int)$existing->created_by!==$u->id || $existing->notes!==$d['notes']) $this->fail('Referensi operasi telah digunakan.','reference'); return; }
   $this->move($p,$u,$d['type'],(int)$d['quantity'],$d['notes'],null,$d['reference']);
  },3);
 }
 public function usePart(User $actor,ServiceOrder $order,array $d): void {
  DB::transaction(function()use($actor,$order,$d){
   $o=ServiceOrder::query()->lockForUpdate()->findOrFail($order->id); $u=$this->user($actor); Gate::forUser($u)->authorize('useParts',$o);
   $reference='USE-'.$o->id.'-'.strtolower($d['reference']);
   $existing=ServiceSparePart::where('usage_reference',$reference)->first();
   if ($existing) { if ((int)$existing->service_order_id!==$o->id || (int)$existing->estimate_item_id!==(int)$d['estimate_item_id'] || $existing->quantity!==(int)$d['quantity'] || (int)$existing->recorded_by!==$u->id) $this->fail('Referensi pemakaian telah digunakan.','reference'); return; }
   if ($o->status!=='in_progress' || $o->payment()->exists()) $this->fail('Pemakaian hanya untuk servis yang sedang dikerjakan dan belum memiliki tagihan.');
   $latest=$o->estimates()->orderByDesc('version')->first();
   if (!$latest || $latest->approval_status!=='approved') $this->fail('Estimasi terbaru belum disetujui.');
   $item=$latest->items()->whereNotNull('spare_part_id')->find($d['estimate_item_id']);
   if (!$item) $this->fail('Spare part belum termasuk estimasi terbaru. Ajukan revisi terlebih dahulu.','estimate_item_id');
   $p=SparePart::query()->lockForUpdate()->findOrFail($item->spare_part_id);
   if (!$p->is_active) $this->fail('Spare part nonaktif.');
   $qty=(int)$d['quantity']; $used=(int)$o->usages()->where('spare_part_id',$p->id)->whereNull('returned_at')->sum('quantity');
   if ($qty>StockMath::remaining($item->quantity,$used)) $this->fail('Jumlah melebihi estimasi disetujui. Ajukan revisi estimasi.');
   if ($qty>$p->stock) $this->fail('Stok tidak mencukupi.');
   $usage=$o->usages()->create(['spare_part_id'=>$p->id,'estimate_item_id'=>$item->id,'quantity'=>$qty,'unit_price'=>$item->unit_price,'recorded_by'=>$u->id,'usage_reference'=>$reference]);
   $this->move($p,$u,'out',$qty,'Pemakaian '.$o->ticket_number,$usage->id);
   $o->statusHistories()->create(['old_status'=>$o->status,'new_status'=>$o->status,'changed_by'=>$u->id,'notes'=>'Pemakaian '.$p->code.' sebanyak '.$qty.'.']);
  },3);
 }
 public function returnPart(User $actor,ServiceOrder $order,ServiceSparePart $usage,string $notes): void {
  DB::transaction(function()use($actor,$order,$usage,$notes){
   $o=ServiceOrder::query()->lockForUpdate()->findOrFail($order->id); $u=$this->user($actor); Gate::forUser($u)->authorize('returnParts',$o);
   $row=$o->usages()->lockForUpdate()->findOrFail($usage->id);
   if ($row->returned_at) return; // Full return only, replay cannot increase stock again.
   if (!in_array($o->status,['in_progress','awaiting_approval','diagnosing','approved'],true) || $o->payment()->exists()) $this->fail('Pengembalian hanya untuk servis aktif sebelum tagihan dibuat.');
   $p=SparePart::query()->lockForUpdate()->findOrFail($row->spare_part_id);
   $original=$row->movement()->first(); if (!$original || $original->type!=='out' || $original->quantity!==$row->quantity || (int)$original->spare_part_id!==$p->id) $this->fail('Histori pemakaian tidak konsisten.');
   $movement=$this->move($p,$u,'return',$row->quantity,'Pengembalian '.$o->ticket_number.' / '.$row->usage_reference.': '.$notes);
   $row->update(['returned_at'=>now(),'returned_by'=>$u->id,'return_movement_id'=>$movement->id]);
   $o->statusHistories()->create(['old_status'=>$o->status,'new_status'=>$o->status,'changed_by'=>$u->id,'notes'=>'Pengembalian '.$p->code.' sebanyak '.$row->quantity.'.']);
  },3);
 }
}
