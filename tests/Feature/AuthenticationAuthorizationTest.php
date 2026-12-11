<?php
namespace Tests\Feature;
use App\Models\User;
use App\Models\ProgramStudi;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\Dosen;
use App\Models\Keahlian;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;
class AuthenticationAuthorizationTest extends TestCase {
    use RefreshDatabase;
    private function user(string $role='admin', bool $active=true): User {
        return User::factory()->create(['role'=>$role,'is_active'=>$active,'password'=>'StrongPassword123']);
    }
    public function test_guests_cannot_access_any_admin_route(): void {
        foreach (app('router')->getRoutes() as $route) {
            if (!str_starts_with($route->getName() ?? '', 'admin.')) continue;
            $url = preg_replace('/\{[^}]+\}/','1',$route->uri());
            foreach (array_diff($route->methods(), ['HEAD']) as $method) {
                $this->call($method, '/'.$url)->assertRedirect(route('login'));
            }
        }
        $this->get('/login')->assertOk()->assertSee('Masuk ke VoltAcademic');
        $this->get('/campus')->assertOk();
    }
    public function test_successful_login_normalizes_email_regenerates_session_and_logs_out(): void {
        $user=$this->user();
        $this->withSession(['marker'=>'preserved']);
        $old=session()->getId();
        $this->post('/login',['email'=>'  '.strtoupper($user->email).'  ','password'=>'StrongPassword123'])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($old,session()->getId());
        $this->get('/login')->assertRedirect(route('dashboard'));
        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
        $this->assertNull(session('marker'));
        $this->get('/logout')->assertStatus(405);
    }
    public function test_invalid_password_and_inactive_account_have_generic_errors(): void {
        $user=$this->user();
        $this->post('/login',['email'=>$user->email,'password'=>'wrong'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $user->forceFill(['is_active'=>false])->save();
        $this->post('/login',['email'=>$user->email,'password'=>'StrongPassword123'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->post('/login',['email'=>['bad'],'password'=>'wrong'])->assertSessionHasErrors('email');
    }
    public function test_five_failures_throttle_even_a_correct_password(): void {
        $user=$this->user();
        for ($i=0;$i<5;$i++) $this->post('/login',['email'=>$user->email,'password'=>'wrong'])->assertSessionHasErrors('email');
        $this->post('/login',['email'=>$user->email,'password'=>'StrongPassword123'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->travel(61)->seconds();
        $this->post('/login',['email'=>$user->email,'password'=>'StrongPassword123'])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($user);
    }
    private function records(): array {
        $prodi=ProgramStudi::create(['kode'=>'TI','nama'=>'Teknik Informatika','aktif'=>true]);
        $student=Mahasiswa::create(['nim'=>'TEST1','nama'=>'Student','email'=>'student@example.test','program_studi_id'=>$prodi->id,'angkatan'=>2026,'status'=>'aktif']);
        $course=MataKuliah::create(['kode'=>'MK1','nama'=>'Database','sks'=>3,'semester'=>1,'aktif'=>true]);
        $dosen=Dosen::create(['nidn'=>'123456','nama'=>'Dosen','email'=>'dosen@example.test','program_studi_id'=>$prodi->id]);
        $skill=Keahlian::create(['kode'=>'DB','nama'=>'Database']);
        return ['mahasiswa'=>$student,'mata-kuliah'=>$course,'program-studi'=>$prodi,'dosen'=>$dosen,'keahlian'=>$skill];
    }
    public function test_viewer_reads_all_resources_but_cannot_mutate_or_open_forms(): void {
        $records=$this->records();
        $this->actingAs($this->user('viewer'));
        foreach ($records as $name=>$record) {
            $this->get(route('admin.'.$name.'.index'))->assertOk()->assertDontSee(route('admin.'.$name.'.create'),false);
            $this->get(route('admin.'.$name.'.show',$record))->assertOk()->assertDontSee(route('admin.'.$name.'.edit',$record),false);
            $this->get(route('admin.'.$name.'.create'))->assertForbidden();
            $this->get(route('admin.'.$name.'.edit',$record))->assertForbidden();
            $this->post(route('admin.'.$name.'.store'),[])->assertForbidden();
            $this->put(route('admin.'.$name.'.update',$record),[])->assertForbidden();
            $this->patch(route('admin.'.$name.'.update',$record),[])->assertForbidden();
            $this->delete(route('admin.'.$name.'.destroy',$record))->assertForbidden();
        }
        foreach (['dashboard','laporan','components'] as $route) $this->get(route('admin.'.$route))->assertOk();
        $student=$records['mahasiswa'];$course=$records['mata-kuliah'];
        $this->post(route('admin.mahasiswa.krs.store',$student),[])->assertForbidden();
        $this->patch(route('admin.mahasiswa.krs.pivot',[$student,$course]),[])->assertForbidden();
        $this->delete(route('admin.mahasiswa.krs.pivot',[$student,$course]),[])->assertForbidden();
        $this->delete(route('admin.mahasiswa.profil.destroy',$student))->assertForbidden();
        $this->delete(route('admin.dosen.profil.destroy',$records['dosen']))->assertForbidden();
        $this->assertDatabaseCount('mahasiswas',1);
        $this->assertDatabaseCount('krs',0);
    }
    public function test_operator_can_manage_academics_but_not_users(): void {
        $operator=$this->user('operator');$target=$this->user('viewer');
        $this->actingAs($operator);
        $this->get(route('admin.mahasiswa.create'))->assertOk();
        $this->post(route('admin.program-studi.store'),['kode'=>'ABC','nama'=>'Program Baru','aktif'=>1])->assertSessionHasNoErrors()->assertRedirect();
        $prodi=ProgramStudi::where('kode','ABC')->firstOrFail();
        $this->put(route('admin.program-studi.update',$prodi),['kode'=>'ABC','nama'=>'Nama Baru','aktif'=>1])->assertSessionHasNoErrors();
        $this->delete(route('admin.program-studi.destroy',$prodi))->assertSessionHasNoErrors();
        foreach (['operator','viewer'] as $role) {
            session()->flush();
            $this->actingAs($this->user($role));
            $this->get(route('admin.users.index'))->assertForbidden();
            $this->get(route('admin.users.create'))->assertForbidden();
            $this->get(route('admin.users.edit',$target))->assertForbidden();
            $this->post(route('admin.users.store'),[])->assertForbidden();
            $this->put(route('admin.users.update',$target),['role'=>'admin'])->assertForbidden();
        }
        $this->assertSame('viewer',$target->fresh()->role);
    }
    public function test_admin_can_create_edit_disable_and_reset_accounts(): void {
        $this->actingAs($this->user());
        $this->get(route('admin.users.index'))->assertOk();
        $this->get(route('admin.users.create'))->assertOk();
        $data=['name'=>'Operator','email'=>'operator@example.test','role'=>'operator','is_active'=>1,'password'=>'StrongPassword456','password_confirmation'=>'StrongPassword456'];
        $this->post(route('admin.users.store'),$data)->assertSessionHasNoErrors()->assertRedirect(route('admin.users.index'));
        $user=User::where('email',$data['email'])->firstOrFail();
        $this->assertTrue(Hash::check($data['password'],$user->password));
        $this->assertNotSame($data['password'],$user->password);
        $this->get(route('admin.users.edit',$user))->assertOk()->assertDontSee($user->password,false);
        $hash=$user->password;
        $data['role']='viewer';$data['is_active']=0;$data['password']='';$data['password_confirmation']='';
        $this->put(route('admin.users.update',$user),$data)->assertSessionHasNoErrors();
        $this->assertSame($hash,$user->fresh()->password);
        $this->assertFalse($user->fresh()->is_active);
        $data['password']='ResetPassword123';$data['password_confirmation']='ResetPassword123';
        $this->put(route('admin.users.update',$user),$data)->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('ResetPassword123',$user->fresh()->password));
    }
    public function test_account_validation_and_self_lockout_protection(): void {
        $admin=$this->user();$this->actingAs($admin);
        $data=['name'=>'Admin','email'=>$admin->email,'role'=>'superadmin','is_active'=>1,'password'=>'short','password_confirmation'=>'different'];
        $this->post(route('admin.users.store'),$data)->assertSessionHasErrors(['email','role','password']);
        $data['password']='';$data['password_confirmation']='';$data['role']='viewer';
        $this->put(route('admin.users.update',$admin),$data)->assertSessionHasErrors('role');
        $data['role']='admin';$data['is_active']=0;
        $this->put(route('admin.users.update',$admin),$data)->assertSessionHasErrors('role');
        $this->assertTrue($admin->fresh()->is_active);
        $this->assertSame('admin',$admin->fresh()->role);
    }
    public function test_disabled_and_unknown_role_users_are_blocked(): void {
        $this->actingAs($this->user('admin',false));
        $this->get('/admin')->assertRedirect(route('login'));$this->assertGuest();
        $this->actingAs($this->user('unknown'));
        $this->get('/admin')->assertForbidden();
    }
    public function test_password_change_invalidates_an_existing_session(): void {
        $user=$this->user('viewer');
        $this->post('/login',['email'=>$user->email,'password'=>'StrongPassword123']);
        $this->get('/admin')->assertOk();
        User::whereKey($user->id)->update(['password'=>Hash::make('NewPassword123')]);
        Auth::forgetGuards();
        $this->get('/admin')->assertRedirect(route('login'));
        $this->assertGuest();
    }
    public function test_bootstrap_command_creates_first_admin_only(): void {
        $this->artisan('app:create-admin')->expectsQuestion('Nama admin','Initial Admin')->expectsQuestion('Email admin','initial@example.test')->expectsQuestion('Password (minimal 12 karakter, huruf besar/kecil dan angka)','StrongPassword123')->expectsQuestion('Ulangi password','StrongPassword123')->expectsOutput('Admin berhasil dibuat. Buka /login.')->assertSuccessful();
        $this->assertDatabaseHas('users',['email'=>'initial@example.test','role'=>'admin','is_active'=>1]);
        $this->artisan('app:create-admin')->expectsOutput('Admin aktif sudah ada. Kelola akun melalui menu Pengguna.')->assertFailed();
        $this->assertDatabaseCount('users',1);
    }
    public function test_unprivileged_mass_assignment_does_not_set_role_or_active(): void {
        $user=User::create(['name'=>'Person','email'=>'person@example.test','password'=>'StrongPassword123','role'=>'admin','is_active'=>false])->fresh();
        $this->assertSame('viewer',$user->role);$this->assertTrue($user->is_active);
    }
}
