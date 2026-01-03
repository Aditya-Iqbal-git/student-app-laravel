<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required',
            'type' => 'required|in:deposit,withdraw',
            'amount'=> 'required|numeric|min:1',
        ]);

        Transaction::create([
            'student_id' => $request->student_id,
            'type'=> $request->type,
            'amount'=> $request->amount,
            'date'=> now(),
        ]);

        return redirect()->back();
    }
}
