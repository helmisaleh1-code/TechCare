<?php
namespace Tests\Feature;

use App\Models\{Diagnostic, DiagnosticCode, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DiagnosticFlowTest extends TestCase {
    use RefreshDatabase;
    private function payload(): array {
        return ['consent'=>true,'report'=>[
            'device_model'=>'DEMO TEST', 'os'=>'Windows 11 DEMO', 'cpu_percent'=>21,
            'ram_percent'=>84, 'storage_percent'=>91, 'battery_percent'=>null,
            'analysis_mode'=>'manual', 'complaint'=>'Data uji fiktif', 'ai_analysis'=>'Simulasi, bukan analisis AI.',
        ]];
    }
    private function token(): string {
        $token = bin2hex(random_bytes(32));
        $admin=User::factory()->create(); $admin->role='admin'; $admin->save();
        DiagnosticCode::create(['token_hash'=>hash('sha256',$token),'issued_by'=>$admin->id,'expires_at'=>now()->addMinutes(30)]);
        return $token;
    }
    public function test_intake_requires_token_consent_and_valid_data(): void {
        $this->postJson('/api/diagnostics',$this->payload())->assertUnauthorized();
        $token = $this->token();
        $headers = ['Authorization'=>'Bearer '.$token];
        $payload=$this->payload(); $payload['consent']=false;
        $this->postJson('/api/diagnostics',$payload,$headers)->assertUnprocessable();
        $payload=$this->payload(); $payload['report']['serial_number']='not allowed';
        $this->postJson('/api/diagnostics',$payload,$headers)->assertUnprocessable();
        $this->assertDatabaseCount('diagnostics',0);
        $this->postJson('/api/diagnostics',$this->payload(),$headers)->assertCreated()->assertJsonStructure(['diagnostic_code']);
        $this->postJson('/api/diagnostics',$this->payload(),$headers)->assertUnauthorized();
        $this->assertDatabaseCount('diagnostics',1);
    }
    public function test_expired_code_is_rejected(): void {
        $token=$this->token();
        DiagnosticCode::where('token_hash',hash('sha256',$token))->update(['expires_at'=>now()->subMinute()]);
        $this->postJson('/api/diagnostics',$this->payload(),['Authorization'=>'Bearer '.$token])->assertUnauthorized();
    }
    public function test_only_admin_can_access_and_manage_reports(): void {
        $token=$this->token();
        $this->postJson('/api/diagnostics',$this->payload(),['Authorization'=>'Bearer '.$token])->assertCreated();
        $d=Diagnostic::firstOrFail();
        $this->get('/admin/diagnostics')->assertRedirect('/login');
        $student=User::factory()->create();
        $this->actingAs($student)->get('/admin/diagnostics')->assertForbidden();
        $this->get('/admin/diagnostics/'.$d->id)->assertForbidden();
        $this->post('/admin/diagnostics/codes')->assertForbidden();
        $this->patch('/admin/diagnostics/'.$d->id,['status'=>'reviewed'])->assertForbidden();
        $this->delete('/admin/diagnostics/'.$d->id)->assertForbidden();
        $admin=User::factory()->create();$admin->role='admin';$admin->save();
        $this->actingAs($admin)->get('/admin/diagnostics')->assertOk()->assertSee('DEMO TEST');
        $this->get('/admin/diagnostics/'.$d->id)->assertOk()->assertSee('Data uji fiktif');
        $this->post('/admin/diagnostics/codes')->assertRedirect('/admin/diagnostics')->assertSessionHas('diagnostic_token');
        $this->patch('/admin/diagnostics/'.$d->id,['status'=>'reviewed','technician_note'=>'Periksa kembali'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('diagnostics',['id'=>$d->id,'status'=>'reviewed']);
        $this->delete('/admin/diagnostics/'.$d->id)->assertRedirect('/admin/diagnostics');
        $this->assertDatabaseCount('diagnostics',0);
    }
}
