<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    // جلب جميع المفضلة
    public function index()
    {
        return Favorite::all();
    }

    // إضافة عنصر مفضل جديد
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'property_id' => 'required|exists:properties,id',
            // يمكنك إضافة المزيد من القواعد حسب الحاجة
        ]);

        $favorite = Favorite::create($request->all());
        return response()->json($favorite, 201);
    }

    // جلب عنصر مفضل محدد
    public function show($id)
    {
        return Favorite::findOrFail($id);
    }

    // تحديث عنصر مفضل
    public function update(Request $request, $id)
    {
        $favorite = Favorite::findOrFail($id);
        $favorite->update($request->all());
        return response()->json($favorite, 200);
    }

    // حذف عنصر مفضل
    public function destroy($id)
    {
        Favorite::destroy($id);
        return response()->json(null, 204);
    }

    // جلب العناصر المفضلة للمستخدم المحدد
    public function getByUser($userId)
    {
        $favorites = Favorite::where('user_id', $userId)->get();
        return response()->json($favorites);
    }

    // جلب العناصر المفضلة للعقار المحدد
    public function getByProperty($propertyId)
    {
        $favorites = Favorite::where('property_id', $propertyId)->get();
        return response()->json($favorites);
    }
}