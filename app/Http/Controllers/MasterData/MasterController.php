<?php
namespace App\Http\Controllers\MasterData;
use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\{Builder,Model};
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB,Gate};
use Illuminate\Validation\{Rule,ValidationException};
abstract class MasterController extends Controller {
 protected function filters(Request $request, array $sorts, array $extra=[]): array {
  return $request->validate(['q'=>['nullable','string','max:100'],'sort'=>['nullable',Rule::in(array_keys($sorts))],
   'direction'=>['nullable','in:asc,desc'],'per_page'=>['nullable','in:10,25,50'],'page'=>['nullable','integer','min:1'],...$extra],
   ['sort.in'=>'Kolom pengurutan tidak valid.','direction.in'=>'Arah pengurutan tidak valid.','per_page.in'=>'Jumlah data per halaman tidak valid.','q.max'=>'Kata pencarian maksimal 100 karakter.']);
 }
 protected function listing(Builder $query,array $data,array $sorts,string $default='name') {
  if (isset($data['q']) && $data['q']!=='') $query->search($data['q']);
  $sort=$data['sort']??$default;
  return $query->orderBy($sorts[$sort],$data['direction']??'asc')->orderBy('id')->paginate((int)($data['per_page']??10))->appends(array_diff_key($data,['page'=>true]));
 }
 protected function deleteSafely(Model $record, callable $hasDependencies, string $message): void {
  Gate::authorize('delete',$record);
  try {
   DB::transaction(function() use($record,$hasDependencies,$message) {
    $locked=$record->newQuery()->lockForUpdate()->findOrFail($record->getKey());
    Gate::authorize('delete',$locked);
    if ($hasDependencies($locked)) throw ValidationException::withMessages(['delete'=>$message]);
    $locked->delete();
   },3);
  } catch(QueryException $e) {
   // A concurrent reference can appear between checks. The FK remains the final guard.
   if (in_array((string)($e->errorInfo[0]??$e->getCode()),['23000','23503'],true)) throw ValidationException::withMessages(['delete'=>$message]);
   throw $e;
  }
 }
}
