<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ImageM;

class ImageMController extends Controller
{
    public function index()
    {
        return ImageM::all();
        //
    }

   
    public function store(Request $request)
    {
        $request->validate([
            'property_id' => 'required|exists:properties,id', 
            'path' =>  'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

          // Handle the file upload
    if ($request->hasFile('path')) {
        $photo = $request->file('path');
        $newPhoto = time() . '_' . $photo->getClientOriginalName(); // Corrected method name
        $photo->move(public_path('uploads'), $newPhoto); // Ensure you're moving the file to a public path
    } else {
        $newPhoto = null; // Or handle it accordingly if no image is uploaded
    }
    $img = ImageM::create([
        'property_id' => $request->property_id,
        'path' => $newPhoto,
    ]);
    return response()->json($img, 200);
    }

   
    public function update(Request $request, $id)
    {
        //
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
        ImageM::destroy($id);
        return response()->json(null, 200);
    }
}
