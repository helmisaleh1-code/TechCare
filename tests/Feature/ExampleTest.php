<?php
namespace Tests\Feature;
use App\Models\{User,Service,Booking};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;
class ExampleTest extends TestCase {
    use RefreshDatabase;
    protected function setUp(): void {parent::setUp();$this->seed();}
    public function test_home_and_registration(): void {
        $this->get('/')->assertOk()->assertSee('TechCare');
        $this->post('/register',['name'=>'Test Student','email'=>'student@example.test','password'=>'TestPassword123','password_confirmation'=>'TestPassword123','role'=>'admin'])->assertRedirect('/dashboard');
        $this->assertDatabaseHas('users',['email'=>'student@example.test','role'=>'student']);
    }
    public function test_booking_permissions_and_workflow(): void {
        $student=User::factory()->create();$other=User::factory()->create();$admin=User::factory()->create();$admin->role='admin';$admin->save();$service=Service::where('category','diagnostic')->firstOrFail();
        $this->actingAs($student)->get('/admin')->assertForbidden();
        $this->post('/booking',['service_id'=>$service->id,'device'=>'Test laptop','complaint'=>'Lambat','visit_date'=>now('Asia/Jakarta')->toDateString(),'estimated_price'=>1])->assertRedirect('/dashboard');
        $b=Booking::firstOrFail();$this->assertEquals($service->price,$b->estimated_price);
        $this->actingAs($other)->patch('/booking/'.$b->id.'/cancel')->assertForbidden();
        $this->actingAs($admin)->patch('/admin/bookings/'.$b->id,['status'=>'completed','estimated_price'=>30000])->assertSessionHasErrors('status');
        foreach(['confirmed','in_progress','completed'] as $status){$this->patch('/admin/bookings/'.$b->id,['status'=>$status,'estimated_price'=>30000])->assertSessionHasNoErrors();$this->assertDatabaseHas('bookings',['id'=>$b->id,'status'=>$status]);}
        $this->actingAs($student)->get('/dashboard')->assertOk()->assertSee('Selesai');
    }
    public function test_rule_bot_and_mock_ai(): void {
        config(['techcare.ai_enabled'=>false]);
        $this->postJson('/assistant',['message'=>'Laptop lemot'])->assertOk()->assertJsonPath('mode','Bot aturan (bukan AI)');
        config(['techcare.ai_enabled'=>true,'techcare.model'=>'gemma3:1b']);
        Http::fake(['http://127.0.0.1:11434/api/chat'=>Http::response(['message'=>['content'=>'{"category":"cleaning"}']],200)]);
        $this->postJson('/assistant',['message'=>'Ingin membersihkan laptop'])->assertOk()->assertJsonPath('mode','AI lokal · gemma3:1b')->assertJsonPath('service_id',Service::where('category','cleaning')->value('id'));
        $this->postJson('/assistant',['message'=>'Baterai bengkak'])->assertOk()->assertJsonPath('mode','Peringatan keselamatan')->assertJsonPath('service_id',null);
    }
}
