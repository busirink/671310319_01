<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Krathong;
use App\Models\KrathongPost;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use DB;

class DashboardController extends Controller
{
    //
    public function index() {
        //[10,30,7]
        //['กระทง1','กระทง2','กระทง3']

        $donutChart = [
            'series' =>[],
            'labels'=>[]
        ];
        $postStats = KrathongPost::with('krathong')
        ->select('krathong_id',DB::raw('count(id) as post_count'))
        ->groupBy('krathong_id')
        ->get();
        
        $donutChart['series']=$postStats->pluck('post_count');
        $donutChart['labels']=$postStats->pluck('krathong.name');

        // dd($donut);

        $barChart =[
            'series' =>[],
            'labels'=>[]
        ];

        $postPerMonth = KrathongPost::select(
            'krathong_id',
            DB::raw("DATE_FORMAT(created_at,'%Y-%m')as month"),
            DB::raw('count(id) as post_count')
        )
        ->groupBy('month','krathong_id')
        ->orderBy('month','asc')
        ->get();
        // dd($postPerMonth);

        $month = $postPerMonth->pluck('month')->unique()->values();
        $barChart['labels']=$month;
        $krathongs = Krathong::find($postPerMonth->pluck('krathong_id')->unique()->values());

        $barChart['series'] = $krathongs->map(function($krathong) use ($postPerMonth,$month){

            $data= $month->map(function($m) use ($postPerMonth,$krathong){
                $postData = $postPerMonth->first(function($item) use($m,$krathong){
                    return $item->month === $m && $item->krathong_id === $krathong->id;
                });
                return $postData ? $postData->post_count:0;
            });
            return[
                'name'=>$krathong->name,
                'data'=>$data,
            ];
        });

        // dd($barChart);

        return Inertia::render('Admin/Dashboard',[
            'donutChart'=>$donutChart,
            'barChart'=>$barChart
        ]);
    }

}