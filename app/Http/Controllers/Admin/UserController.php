<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
class UserController extends Controller {
    public function index() { return view('admin.users.index', ['users'=>User::orderBy('name')->paginate(15)]); }
    public function create() { return view('admin.users.form', ['item'=>new User(['is_active'=>true])]); }
    public function store(Request $request) {
        $data = $this->validated($request);
        $user = new User;
        $user->forceFill($data)->save();
        return redirect()->route('admin.users.index')->with('success','Akun berhasil dibuat.');
    }
    public function edit(User $user) { return view('admin.users.form', ['item'=>$user]); }
    public function update(Request $request, User $user) {
        $data = $this->validated($request, $user);
        return DB::transaction(function () use ($request, $user, $data) {
        $admins = User::where('role','admin')->where('is_active',true)->orderBy('id')->lockForUpdate()->get();
        abort_unless($admins->contains('id', $request->user()->id), 403);
        // An administrator cannot remove their own access. This also preserves an active administrator.
        if ($request->user()->is($user) && ($data['role'] !== 'admin' || !$data['is_active'])) {
            throw \Illuminate\Validation\ValidationException::withMessages(['role'=>'Anda tidak dapat menonaktifkan atau menurunkan peran akun sendiri.']);
        }
        if (empty($data['password'])) unset($data['password']);
        else $data['remember_token'] = Str::random(60);
        $user->forceFill($data)->save();
        return redirect()->route('admin.users.index')->with('success','Akun berhasil diperbarui.');
        });
    }
    private function validated(Request $request, ?User $user = null): array {
        if (is_string($request->input('email'))) $request->merge(['email'=>Str::lower(trim($request->input('email')))]);
        return $request->validate([
            'name'=>['required','string','max:255'],
            'email'=>['required','email','max:255',Rule::unique('users')->ignore($user)],
            'role'=>['required',Rule::in(User::ROLES)],
            'is_active'=>['required','boolean'],
            'password'=>[$user ? 'nullable' : 'required','string','max:255','confirmed',Password::min(12)->mixedCase()->numbers()],
        ]);
    }
}
