<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PropertyType;

class PropertyTypeController extends Controller
{
    
    public function index()
    {
        return PropertyType::all();
        //
    }

   
  
    public function store(Request $request)
    {
        $request->validate([
            'type_name' => 'required|string|max:255',
            'type_icon' =>  'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

          // Handle the file upload
    if ($request->hasFile('type_icon')) {
        $photo = $request->file('type_icon');
        $newPhoto = time() . '_' . $photo->getClientOriginalName(); // Corrected method name
        $photo->move(public_path('uploads'), $newPhoto); // Ensure you're moving the file to a public path
    } else {
        $newPhoto = null; // Or handle it accordingly if no image is uploaded
    }
    $type = PropertyType::create([
        'type_name' => $request->type_name,
        'type_icon' => $newPhoto,
    ]);
    return response()->json($type, 200);
    }

    public function update(Request $request, $id)
    {
        // Find the property type by ID
        $property = PropertyType::findOrFail($id);
    
        // Prepare an array to hold the updated data
        $updateData = [];
    
        // Check if a new file has been uploaded
        if ($request->hasFile('type_icon')) {
            $photo = $request->file('type_icon');
            $newPhoto = time() . '_' . $photo->getClientOriginalName(); // Corrected method name
            $photo->move(public_path('uploads'), $newPhoto); // Ensure you're moving the file to a public path
            $updateData['type_icon'] = $newPhoto; // Add the new photo name to the update data
        }
    
        // Add the type_name to the update data
        if ($request->filled('type_name')) {
            $updateData['type_name'] = $request->type_name;
        }
    
        // Update the property type with the new data
        $property->update($updateData);
    
        return response()->json($property, 200);
    }

   
    public function destroy($id)
    {
        PropertyType::destroy($id);
        return response()->json(null, 200);
    }
}
