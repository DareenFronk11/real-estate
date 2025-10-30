<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;
use Illuminate\Support\Facades\Auth;

class PropertyController extends Controller
{
    public function propertyUser()
    {
        $userId = Auth::id();
// Use eager loading to get properties for the specified user along with their images
$properties = Property::with('images')->where('user_id', $userId)->get();
    
return response()->json($properties, 200);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $properties = Property::with('images')->get();
        return response()->json($properties, 200);
    
    }

   
    public function store(Request $request)
    {
        $request->validate([
            'address' => 'required|string|max:255',
            'price' =>  'required|numeric',
            'description' => 'nullable|string',
            'number_of_livingroom' =>  'nullable|integer',
            'number_of_badroom' =>  'nullable|integer',
            'number_of_kitchen' =>   'nullable|integer',
            'user_id' => 'required|exists:users,id',
            'city_id' => 'required|exists:cities,id',
            'property_type_id' => 'required|exists:property_types,id', 
        ]);
        $property = Property::create($request->all());
        return response()->json($property, 200);
        //
    }

   
   
    public function update(Request $request, $id)
    {
        //
           //
           $pro = Property::findOrFail($id);
           $pro->update($request->all());
           return response()->json($pro, 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Property::destroy($id);
        return response()->json(null, 200);
        //
    }
}
