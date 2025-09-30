<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class profilecontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $users = DB::table('users')
             ->select('name', 'email', 'address', 'about_user','role')
             ->get();
            $userid = Auth::id(); // Ambil ID user yang login
        
            $user = DB::table('users')
                ->select('name', 'email', 'address', 'about_user','role')
                ->where('id', $userid, )
                ->first(); // Ambil data pertama
        

            // return dd($user,$userid,$users);
            return view('layouts.pages.profile.index', compact('user', 'userid', 'users'));
        } catch (\Throwable $th) {
            throw $th;
        } 
    }

    /**
     * Show the form for creating a new resource.
     */
    public function settings()
    {
        try {
            $userid = Auth::id(); // Ambil ID user yang login
    
            $user = DB::table('users')
                ->select('name', 'email', 'address', 'about_user')
                ->where('id', $userid)
                ->first(); // Ambil data pertama
        
            // return dd($user,$userid);
            return view('layouts.pages.profile.settings', compact('user', 'userid'));
        } catch (\Throwable $th) {
            throw $th;
        }
    }   
    /**
     * Store a newly created resource in storage.
     */ 
    public function store(Request $request)
    {
        try {
            $userId = Auth::id();
    
        DB::table('users')
            ->where('id', $userId)
            ->updateOrInsert( // Jika belum ada data, insert. Jika ada, update.
                ['id' => $userId],
                [
                    'name' => $request->name,
                    'email' => $request->email,
                    'address' => $request->address,
                    'about_user' => $request->about_user,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        
            return redirect('/profile')->with('success', 'Profil berhasil diubah/dibuat!');
        } catch (\Throwable $th) {
            throw $th;
        }
        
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
        try {
            $user = DB::table('users')
                        ->where('id', $id)
                        ->first();
        
            // return dd($users);
            return view('layouts.pages.profile.edit', compact('user'));
        } catch (\Throwable $th) {
            throw $th;
        }
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            DB::table('users')
                ->where('id', $id)
                ->update( // Jika belum ada data, insert. Jika ada, update.
                    [
                        'name' => $request->name,
                        'email' => $request->email,
                        'address' => $request->address,
                        'about_user' => $request->about_user,
                        'role' => $request->role,
                        'districk' => $request->districk,
                        'updated_at' => now(),
                    ]
                );

            return redirect("/profile/users")->with('success', 'Data User Berhasil Diubah');
        } catch (\Throwable $th) {
            throw $th;
        }
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            // dd($id);
            DB::table('users')
                ->where('id', $id)
                ->delete();

            return redirect('/profile/users')->with('success', 'Data User Berhasil Dihapus');
        } catch (\Throwable $th) {
            throw $th;
        }
        
        
    }

    public function users()
    {
        try {
            $users = DB::table('users')
                ->select()
                ->orderBy('id', 'desc') // Mengurutkan berdasarkan tanggal pembuatan
                ->paginate(10);
                //  ->get();
                
            // return dd($users);
            return view('layouts.pages.profile.users', compact('users'));
        } catch (\Throwable $th) {
            throw $th;
        }
        
    }
}
