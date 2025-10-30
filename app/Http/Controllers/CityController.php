<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\City;
class CityController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        return City::all();
    }

  
    public function store(Request $request)
    {
        //
        $request->validate([
            'region' => 'required|string|max:255',
            'city_name' =>  'nullable|string|max:255',
            'country' =>  'nullable|string|max:255',
            'state' =>  'nullable|string|max:255',
        ]);
        $city = City::create($request->all());
        return response()->json($city, 200);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
        $city = City::findOrFail($id);
        $city->update($request->all());
        return response()->json($city, 200);

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
        City::destroy($id);
        return response()->json(null, 200);
    }
}
