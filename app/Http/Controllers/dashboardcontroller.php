<?php

namespace App\Http\Controllers;

// use Illuminate\Container\Attributes\DB;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class dashboardcontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $count = DB::selectOne("SELECT COUNT(*) as total_count FROM users")->total_count;
        
        if (auth()->check()) {
            if (auth()->user()->role == 'admin') {
                $countfc = DB::table('familycards as fc')
                    ->count();
            } else {
                $userward = auth()->user()->districk; 
                $countfc = DB::table('familycards')
                                ->where('districk', $userward)
                                ->count();
            };
        } else {
            $countfc = 0;
        };  
         return view('layouts.pages.dashboard.index', 
         compact('count', 'countfc')
        );
    }
    public function index1()
    {
        return view('layouts.pages.dashboard.index1');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
