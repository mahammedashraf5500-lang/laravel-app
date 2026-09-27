<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Massage;

class MassageController extends Controller
{
    public function index()
    {
        $massages = Massage::orderBy('created_at', 'desc')->get();
        return view('dashboard.pages.massage', compact('massages'));
    }

    public function destroy($id)
    {
        $massage = Massage::findOrFail($id);
        $massage->delete();
        return redirect()->back()->with('success', 'Message deleted successfully');
    }

    public function markAsRead($id)
    {
        $massage = Massage::findOrFail($id);
        $massage->view = 'read';
        $massage->save();
        
        return response()->json(['success' => true]);
    }
}
