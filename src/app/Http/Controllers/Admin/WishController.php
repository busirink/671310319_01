<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\KrathongPost;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;

class WishController extends Controller
{
    public function index() {
        $wishes = KrathongPost::paginate('10');
        return Inertia::render('Admin/Wish',['wishes'=>$wishes]);
    }

    public function destroy(KrathongPost $krathongPost){
        $krathongPost->delete();
        return redirect()->back();
    }
}