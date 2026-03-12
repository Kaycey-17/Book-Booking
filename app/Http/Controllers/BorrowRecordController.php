<?php

namespace App\Http\Controllers;

use App\Models\BorrowRecord;
use Illuminate\Http\Request;

class BorrowRecordController extends Controller
{

    public function index()
    {
        $records = BorrowRecord::all();
        return view('borrow.index', compact('records'));
    }

    public function create()
    {
        return view('borrow.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'borrower_name' => 'required',
            'book_title' => 'required',
            'status' => 'required|in:borrowed,returned'
        ]);

        BorrowRecord::create($request->all());

        return redirect('/')->with('success','Record created successfully');
    }

    public function edit(BorrowRecord $borrow)
    {
        return view('borrow.edit', compact('borrow'));
    }

    public function update(Request $request, BorrowRecord $borrow)
    {
        $request->validate([
            'borrower_name' => 'required',
            'book_title' => 'required',
            'status' => 'required|in:borrowed,returned'
        ]);

        $borrow->update($request->all());

        return redirect('/')->with('success','Record updated successfully');
    }

    public function destroy(BorrowRecord $borrow)
    {
        $borrow->delete();

        return redirect('/')->with('success','Record deleted successfully');
    }
}