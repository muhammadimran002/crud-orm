<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;
use function PHPUnit\Framework\fileExists;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $images = Teacher::all();
        return view('file-upload', compact('images'));
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $req)
    {
        $req->validate([
            'photo' => 'required|mimes:jpg,png,jpeg|max:5000',
        ]);

        $file = $req->file('photo')->getClientOriginalName();
        $extension = $req->file('photo')->extension();
        $filename = $file ;
        $path = $req->file('photo')->storeAs('images', $filename, 'public');

        Teacher::create([
            'file_name' => $path,
        ]);

        return redirect()->route('teacher.index')->with('status', 'Image is added successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Teacher $teacher)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Teacher $teacher)
    {
        return view('file-update', compact('teacher'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Teacher $teacher)
    {
{
        $request->validate([
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:3000',
        ]);

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('teachers', 'public');
            $teacher->file_name = $path;
        }

        $teacher->save();

        return redirect()->route('teacher.index')->with('status', 'Teacher updated successfully.');
}
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Teacher $teacher)
    {
        $teacher->delete();

        $image_path = public_path('storage/') . $teacher->file_name;
        if(fileExists($image_path)){
            unlink($image_path);
            return redirect()->route('teacher.index')
                ->with('status', 'Image deleted successfully.');
        }
    }
}
