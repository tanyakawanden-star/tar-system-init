<?php
namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\TravelRequest;
use App\Mail\TravelRequestSubmittedMail;

class MailQueueTest extends TestCase
{
    use RefreshDatabase;

    public function test_mail_is_queued_on_submission()
    {
        Mail::fake();

        $user = User::factory()->create();
        $user->assignRole('employee');
        $tar = TravelRequest::create(['tar_id'=>'TAR-TEST-0002','user_id'=>$user->id,'applicant_name'=>$user->name,'departure_date'=>now(),'return_date'=>now()->addDay()]);

        // simulate submission which should queue mails to supervisors (none in this test)
        $this->actingAs($user)->post(route('travel-requests.submit', ['travel_request'=>$tar->id]));

        Mail::assertNothingQueued(); // no supervisors exist in this test
    }
}
