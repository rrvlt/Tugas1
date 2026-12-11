<?php
namespace App\Console\Commands;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
class CreateAdmin extends Command {
    protected $signature = 'app:create-admin';
    protected $description = 'Membuat admin pertama secara interaktif tanpa password bawaan';
    public function handle(): int {
        if (User::where('role','admin')->where('is_active',true)->exists()) {
            $this->error('Admin aktif sudah ada. Kelola akun melalui menu Pengguna.');
            return self::FAILURE;
        }
        $data = ['name'=>$this->ask('Nama admin'), 'email'=>Str::lower(trim((string)$this->ask('Email admin'))), 'password'=>$this->secret('Password (minimal 12 karakter, huruf besar/kecil dan angka)'), 'password_confirmation'=>$this->secret('Ulangi password')];
        $validator = Validator::make($data, ['name'=>'required|string|max:255','email'=>'required|email|max:255|unique:users,email','password'=>['required','string','max:255','confirmed',Password::min(12)->mixedCase()->numbers()]]);
        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) $this->error($error);
            return self::FAILURE;
        }
        unset($data['password_confirmation']);
        (new User)->forceFill([...$data,'role'=>'admin','is_active'=>true])->save();
        $this->info('Admin berhasil dibuat. Buka /login.');
        return self::SUCCESS;
    }
}
