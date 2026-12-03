<?php
namespace App\Http\Controllers;
use App\Models\ElectronicCategory;
use Illuminate\View\View;
class HomeController extends Controller {
 public function index(): View { return view('public.home',['categories'=>ElectronicCategory::query()->orderBy('name')->get(['id','name','description'])]); }
 public function about(): View { return view('public.about'); }
}
