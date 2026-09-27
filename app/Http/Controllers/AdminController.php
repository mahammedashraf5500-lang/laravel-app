<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdminsRequest;
use App\Models\Admin;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $admins = Admin::all();  
        return view('dashboard.pages.admins.view', compact('admins'));
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.pages.admins.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AdminsRequest $request)
    {

        $data = $request->except('_token');

       $data['img'] = $request->file('img')->store('admins', 'public');
         Admin::create($data);
        return to_route('admin.index');

    }

    

    
    public function edit(Admin $admin)
    {
         return view('dashboard.pages.admins.edit', compact('admin'));
    }
 
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Admin $admin)
    {
        if ($request->hasFile('img')) {
            unlink(storage_path("app/public/$admin->img"));
            $data= $request->except('_token , _method');
            $data['img'] = $request->file('img')->store('admins', 'public');
            $admin->update($data); 
        }else{
            $admin->update($request->except('_token', '_method', 'img'));
            return to_route('admin.index');
        }
    }
  
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Admin $admin)
    {
        // return $admin->img;
     unlink(storage_path("app/public/$admin->img"));
        $admin->delete();
        return to_route('admin.index');
    }
}
