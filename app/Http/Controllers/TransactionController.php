<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    // جلب جميع المعاملات
    public function index()
    {
        return Transaction::all();
    }

    // إضافة معاملة جديدة
    public function store(Request $request)
    {
        $request->validate([
            'transaction_date' => 'required|date',
            'transaction_type' => 'required|string',
            'transaction_status' => 'required|string',
            'final_price' => 'required|numeric',
            'user_id' => 'required|exists:users,id',
            'property_id' => 'required|exists:properties,id',
        ]);

        $transaction = Transaction::create($request->all());
        return response()->json($transaction, 201);
    }

    // جلب معاملة محددة
    public function show($id)
    {
        return Transaction::findOrFail($id);
    }

    // تحديث معاملة
    public function update(Request $request, $id)
    {
        $transaction = Transaction::findOrFail($id);

        $request->validate([
            'transaction_date' => 'date',
            'transaction_type' => 'string',
            'transaction_status' => 'string',
            'final_price' => 'numeric',
            'user_id' => 'exists:users,id',
            'property_id' => 'exists:properties,id',
            'city_id' =>'exists:properties,id'
        ]);

        $transaction->update($request->all());
        return response()->json($transaction, 200);
    }

    // حذف معاملة
    public function destroy($id)
    {
        Transaction::destroy($id);
        return response()->json(null, 204);
    }

    // جلب معاملات المستخدم المحدد
    public function getByUser($userId)
    {
        $transactions = Transaction::where('user_id', $userId)->get();
        return response()->json($transactions);
    }

    // جلب معاملات العقار المحدد
    public function getByProperty($propertyId)
    {
        $transactions = Transaction::where('property_id', $propertyId)->get();
        return response()->json($transactions);
    }

    // جلب معاملات بنوع محدد
    public function getByType($transactionType)
    {
        $transactions = Transaction::where('transaction_type', $transactionType)->get();
        return response()->json($transactions);
    }

    // جلب معاملات بحالة محددة
    public function getByStatus($transactionStatus)
    {
        $transactions = Transaction::where('transaction_status', $transactionStatus)->get();
        return response()->json($transactions);
    }
}