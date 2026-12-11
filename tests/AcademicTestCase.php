<?php
namespace Tests;
use App\Models\User;
abstract class AcademicTestCase extends TestCase {
    protected function setUp(): void {
        parent::setUp();
        $user = User::factory()->create(['name'=>'Yoga', 'role'=>'admin', 'is_active'=>true]);
        $this->actingAs($user);
    }
}
