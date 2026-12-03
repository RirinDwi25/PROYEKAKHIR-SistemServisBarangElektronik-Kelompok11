<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Http\Requests\{StoreInternalUserRequest,UpdateUserAccessRequest};
use App\Models\User;
use App\Services\UserAccessService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
class UserController extends Controller {
 public function index(Request $request) {
  Gate::authorize('viewAny',User::class);
  $data=$request->validate(['q'=>['nullable','string','max:100'],'role'=>['nullable','in:admin,staff,technician,customer'],'active'=>['nullable','in:0,1'],'sort'=>['nullable','in:name,email,created_at'],'direction'=>['nullable','in:asc,desc'],'per_page'=>['nullable','in:10,25,50'],'page'=>['nullable','integer','min:1']]);
  $users=User::with('roles')->when(isset($data['q']) && $data['q']!=='',fn($q)=>$q->where(fn($q)=>$q->whereLike('name','%'.$data['q'].'%')->orWhereLike('email','%'.$data['q'].'%')))->when($data['role']??null,fn($q,$r)=>$q->role($r))->when(isset($data['active']),fn($q)=>$q->where('is_active',(bool)$data['active']))->orderBy($data['sort']??'name',$data['direction']??'asc')->orderBy('id')->paginate((int)($data['per_page']??10))->appends(array_diff_key($data,['page'=>true]));
  return view('admin.users.index',compact('users'));
 }
 public function create() { Gate::authorize('create',User::class); return view('admin.users.create'); }
 public function store(StoreInternalUserRequest $request,UserAccessService $service) { $service->create($request->user(),$request->validated()); return redirect()->route('admin.users.index')->with('status','Pengguna internal berhasil dibuat.'); }
 public function edit(User $user) { Gate::authorize('update',$user); return view('admin.users.edit',['account'=>$user->load('roles')]); }
 public function update(UpdateUserAccessRequest $request,User $user,UserAccessService $service) { $service->update($request->user(),$user,$request->validated()); return redirect()->route('admin.users.index')->with('status','Akses pengguna diperbarui.'); }
}
