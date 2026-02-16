<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Krathong;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;

class KrathongController extends Controller

{  
    public function index() {
        $krathongs = Krathong::paginate(1);
        // dd($krathongs);
        return Inertia::render('Admin/Krathong',['krathongs'=>$krathongs]);
    }
    public function create() {
        // $krathongs = Krathong::paginate(1);
        // dd($krathongs);
        return Inertia::render('Admin/KrathongForm');
    }

    public function store (Request $request) {

        $request->validate(
            [
                'name' => 'required|string',
                'detail' => 'required|string',
                'img'=>'required|image|mimes:jpeg,png,jpg,gif|max:2048'
            ],
            [
                'name.required' => 'กรุณากรอก ชื่อ',
                'detail.required' => 'กรุณากรอก รายละเอียด',
            ]
        );
        

        $file = $request->file('img');
        $filename = time().'.'.$file->getClientOriginalExtension();//123456.jpg
        $file->move(public_path('images'),$filename);

        Krathong::create([
            'name'=>$request->input('name'),
            'detail'=>$request->input('detail'),
            'img'=>$filename,
        ]);

        return redirect()->to('/admin/krathong');
    }
    public function edit(Krathong $krathong){
        //edit(Krathong $krathong) ====> $krathong = Krathong::where('id',$id)->first();
        //dd($krathong)
        return Inertia::render('Admin/KrathongForm',['krathong'=>$krathong]);
    }


    public function update (Request $request,Krathong $krathong) {

        $request->validate(
            [
                'name' => 'required|string',
                'detail' => 'required|string',
                'img'=>'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
            ],
            [
                'name.required' => 'กรุณากรอก ชื่อ',
                'detail.required' => 'กรุณากรอก รายละเอียด',
            ]
        );
        
    $data = [
            'name'=>$request->input('name'),
            'detail'=>$request->input('detail'),      
    ];
    

    if($request ->hasFile('img')) {
        $file = $request->file('img');
        $filename = time().'.'.$file->getClientOriginalExtension();//123456.jpg
        $file->move(public_path('images'),$filename);
        $data['img']= $filename;
    }
        

        $krathong->update($data);

        // return redirect()->to('/admin/krathong'.$krathong->id.'/edit');
        return Inertia::location(route('admin.krathong.edit',$krathong->id));
    }

    public function destroy(Krathong $krathong){
        $krathong->delete();
        return redirect()->back();
    }

}