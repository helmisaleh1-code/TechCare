<?php
namespace App\Http\Controllers;
use App\Models\{Booking,Service,User};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class AdminController extends Controller {
    public function index(Request $r){
        $status=$r->query('status');$q=Booking::with(['user','service'])->latest();
        if(is_string($status)&&array_key_exists($status,Booking::STATUSES))$q->where('status',$status);
        return view('admin.index',['bookings'=>$q->paginate(12)->withQueryString(),'stats'=>['Total pesanan'=>Booking::count(),'Menunggu'=>Booking::where('status','pending')->count(),'Pelanggan'=>User::where('role','student')->count(),'Estimasi servis selesai'=>'Rp'.number_format(Booking::where('status','completed')->sum('estimated_price'),0,',','.')]]);
    }
    public function services(){return view('admin.services',['services'=>Service::orderBy('id')->get()]);}
    private function data(Request $r,?Service $service=null){return $r->validate(['name'=>'required|string|max:100','category'=>['required','alpha_dash','max:40',Rule::unique('services','category')->ignore($service?->id)],'description'=>'required|string|max:500','price'=>'required|integer|min:0|max:10000000','active'=>'required|boolean']);}
    public function storeService(Request $r){Service::create($this->data($r));return back()->with('success','Layanan ditambahkan.');}
    public function updateService(Request $r,Service $service){$service->update($this->data($r,$service));return back()->with('success','Layanan diperbarui.');}
    public function updateBooking(Request $r,Booking $booking){
        $data=$r->validate(['status'=>['required',Rule::in(array_merge([$booking->status],Booking::TRANSITIONS[$booking->status]??[]))],'estimated_price'=>'required|integer|min:0|max:10000000','admin_note'=>'nullable|string|max:1000']);
        if(in_array($booking->status,['completed','cancelled'],true))return back()->with('error','Pesanan sudah ditutup.');
        $ok=Booking::whereKey($booking->id)->where('status',$booking->status)->update($data);
        return back()->with($ok?'success':'error',$ok?'Pesanan diperbarui.':'Status berubah. Muat ulang halaman.');
    }
    public function customers(){return view('admin.customers',['customers'=>User::where('role','student')->withCount('bookings')->latest()->paginate(15)]);}
}
