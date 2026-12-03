<?php
namespace App\Enums;
enum ServiceStatus: string {
 case Pending='pending'; case Received='received'; case Diagnosing='diagnosing'; case AwaitingApproval='awaiting_approval'; case Approved='approved'; case InProgress='in_progress'; case Completed='completed'; case Delivered='delivered'; case Cancelled='cancelled';
 public static function labels(): array { return ['pending'=>'Pengajuan baru','received'=>'Barang diterima','diagnosing'=>'Diagnosis','awaiting_approval'=>'Menunggu persetujuan','approved'=>'Estimasi disetujui','in_progress'=>'Sedang diperbaiki','completed'=>'Pengerjaan selesai','delivered'=>'Barang diserahkan','cancelled'=>'Dibatalkan']; }
 public function label(): string { return self::labels()[$this->value]; }
 public function allows(self $next): bool { return in_array($next,match($this){
  self::Pending=>[self::Received,self::Cancelled], self::Received=>[self::Diagnosing,self::Cancelled],
  self::Diagnosing=>[self::AwaitingApproval,self::Cancelled], self::AwaitingApproval=>[self::Approved,self::Diagnosing,self::Cancelled],
  self::Approved=>[self::InProgress,self::AwaitingApproval,self::Cancelled], self::InProgress=>[self::AwaitingApproval,self::Completed],
  self::Completed=>[self::Delivered], // Only PaymentService may execute paid delivery.
  default=>[],
 },true); }
}
