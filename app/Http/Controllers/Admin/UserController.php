<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Inertia\Inertia;
use OwenIt\Auditing\Models\Audit;

class UserController extends Controller
{
  public function index(Request $request)
  {
    $users = User::all();
    $total = $users->count();

    return Inertia::render('admin/Users', [
      'users' => $users,
      'total' => $total,
    ]);
  }

  public function auditAll(Request $request)
  {
    $audits = Audit::where('auditable_type', \App\Models\User::class)
      ->with(['user', 'auditable'])
      ->orderBy('created_at', 'desc')
      ->get();


    return Inertia::render('admin/UserAudit', [
      'audits' => $audits,
    ]);
  }

  public function toggleVerify(User $user)
  {
    // Переключаем статус verified_at
    $user->verified_at = $user->verified_at ? null : Carbon::now();
    $user->save();

    return response()->json([
      'message' => 'Статус обновлен',
      'user' => $user,
    ]);
  }
}
