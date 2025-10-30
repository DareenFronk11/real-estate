<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    // جلب جميع التقييمات
    public function index()
    {
        return Review::all();
    }

    // إضافة تقييم جديد
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'property_id' => 'required|exists:properties,id',
            'comment' => 'required|string',
            'rating' => 'required|string|min:1|max:10',
            //'review_date' => 'required|date', // اذا اردت ان يتم ادخال التاريخ من المستخدم
        ]);

        $review = new Review($request->all());
        //$review->review_date = Carbon::now(); // يتم تعيين التاريخ الحالي تلقائيا.
        $review->save();

        return response()->json($review, 201);
    }

    // جلب تقييم محدد
    public function show($id)
    {
        return Review::findOrFail($id);
    }

    // تحديث تقييم
    public function update(Request $request, $id)
    {
        $review = Review::findOrFail($id);

        $request->validate([
            'user_id' => 'exists:users,id',
            'property_id' => 'exists:properties,id',
            'comment' => 'string',
            'rating' => 'integer|min:1|max:5',
            'review_date' => 'date',
        ]);

        $review->update($request->all());
        return response()->json($review, 200);
    }

    // حذف تقييم
    public function destroy($id)
    {
        Review::destroy($id);
        return response()->json(null, 204);
    }

    // جلب تقييمات المستخدم المحدد
    public function getByUser($userId)
    {
        $reviews = Review::where('user_id', $userId)->get();
        return response()->json($reviews);
    }

    // جلب تقييمات العقار المحدد
    public function getByProperty($propertyId)
    {
        $reviews = Review::where('property_id', $propertyId)->get();
        return response()->json($reviews);
    }

    // جلب متوسط تقييم العقار المحدد
    public function getAverageRatingByProperty($propertyId)
    {
        $averageRating = Review::where('property_id', $propertyId)->avg('rating');
        return response()->json(['average_rating' => $averageRating]);
    }
}