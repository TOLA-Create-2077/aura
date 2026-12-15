<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminContactController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('contacts');

        // Filter តាមខែ
        if ($request->filled('month')) {
            $query->whereMonth('created_at', $request->month);
        }

        // Filter តាមឆ្នាំ
        if ($request->filled('year')) {
            $query->whereYear('created_at', $request->year);
        }

        $contacts = $query->latest('created_at')
                          ->paginate(10)
                          ->appends($request->query());

        return view('admin.contacts.index', compact('contacts'));
    }

    public function destroy($id)
    {
        DB::table('contacts')->where('id', $id)->delete();
        return redirect()->route('admin.contacts.index')->with('success', 'Contact message deleted successfully.');
    }
}