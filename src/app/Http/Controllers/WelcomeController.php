<?php

namespace App\Http\Controllers;

use App\Events\newKrathongPost;
use App\Models\Krathong;
use App\Models\KrathongPost;
use Illuminate\Http\Request;
use Inertia\Inertia;
use DB;

class WelcomeController extends Controller
{
    //
    public function index() {
        $posts = KrathongPost::with('krathong')->orderby('created_at','desc')->take(10)->get();
        $data = [];
        if($posts) {
            foreach ($posts as $post) {
                $data[]=[
                    'id'=>$post->id,
                    'img'=>$post->krathong->img,
                    'wish'=>$post->message
                ];
            }
        }
        $counts =KrathongPost::select('krathong_id',DB::raw('count(*)as total'))
                ->groupBy('krathong_id')->pluck('total','krathong_id');

        return Inertia::render('Welcome',['posts'=>$data,'counts'=>$counts]);
    }

    public function store (Request $request) {
        $request->validate(
            [
                'message' => 'required|string',
            ],
            [
                'message.required' => 'กรุณากรอกข้อความ',
                'message.string' => 'ข้อความต้องเป็นตัวอักษร',
            ]
         );

         
        $post = KrathongPost::create([
            'krathong_id'=>$request->krathong_id,
            'message'=>$request->message,
            
        ]);
        //เราจะส่งข้อมูลตรงนี้ลงถนน ในรูปแบบ  {id:1, img:'krathong-1.png','wish':'รวยๆ'}

        broadcast(new newKrathongPost($post));
         return Inertia::location('/loikrathong/thankyou');

    }

    public function create(){
        $krathongs = Krathong::get();
        return Inertia::render('Create',['krathongs'=>$krathongs]);
    }
    public function thankyou(){
        return Inertia::render('Thankyou');
    }
}
