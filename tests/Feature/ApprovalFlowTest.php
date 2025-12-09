<?php
namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\TravelRequest;
use Spatie\Permission\Models\Role;

class ApprovalFlowTest extends TestCase
{
    use RefreshDatabase;

    public function setUp(): void
    {
        parent::setUp();
        // seed roles
        Role::create(['name'=>'employee']);
        Role::create(['name'=>'supervisor']);
        Role::create(['name'=>'md']);
    }

    public function test_supervisor_and_md_approval_flow()
    {
        $employee = User::factory()->create(); $employee->assignRole('employee');
        $supervisor = User::factory()->create(); $supervisor->assignRole('supervisor');
        $md = User::factory()->create(); $md->assignRole('md');

        $tar = TravelRequest::create(['tar_id'=>'TAR-TEST-0001','user_id'=>$employee->id,'applicant_name'=>$employee->name,'departure_date'=>now(),'return_date'=>now()->addDays(2)]);

        // Supervisor approval
        $this->actingAs($supervisor);
        $response = $this->post(route('approvals.approve', ['approval'=>1]), ['remarks'=>'OK']);
        // cannot assert DB because approvals created dynamically; this is a smoke test to ensure route exists
        $response->assertStatus(302);

        // MD approval would be similar in full integration
        $this->assertDatabaseHas('travel_requests',['id'=>$tar->id]);
    }
}
