<?php
namespace App\Http\Controllers;
use App\Models\{Service,Booking};
use Illuminate\Http\Request;
use Illuminate\Support\Str;
class TechCareController extends Controller {
    public function home(){return view('home',['services'=>Service::where('active',true)->orderBy('id')->get()]);}
    public function dashboard(Request $r){if($r->user()->role==='admin')return redirect()->route('admin.index');return view('dashboard',['bookings'=>$r->user()->bookings()->with('service')->latest()->paginate(10)]);}
    public function bookingForm(Request $r){abort_unless($r->user()->role==='student',403);return view('booking',['services'=>Service::where('active',true)->get()]);}
    public function book(Request $r){
        abort_unless($r->user()->role==='student',403);
        $data=$r->validate(['service_id'=>'required|integer|exists:services,id','device'=>'required|string|max:120','complaint'=>'required|string|max:1000','visit_date'=>'required|date_format:Y-m-d|after_or_equal:'.now('Asia/Jakarta')->toDateString().'|before_or_equal:'.now('Asia/Jakarta')->addDays(60)->toDateString()]);
        $service=Service::where('active',true)->findOrFail($data['service_id']);
        $r->user()->bookings()->create($data+['code'=>'TC-'.Str::upper((string)Str::ulid()),'estimated_price'=>$service->price,'status'=>'pending']);
        return redirect()->route('dashboard')->with('success','Pemesanan berhasil dibuat. Tunggu konfirmasi admin.');
    }
    public function cancel(Request $r,Booking $booking){
        abort_unless($booking->user_id===$r->user()->id && $r->user()->role==='student',403);
        $ok=Booking::whereKey($booking->id)->where('status','pending')->update(['status'=>'cancelled']);
        return back()->with($ok?'success':'error',$ok?'Pesanan dibatalkan.':'Pesanan tidak dapat dibatalkan melalui menu ini.');
    }
}
