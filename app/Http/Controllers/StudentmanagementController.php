<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\studentmanagement;

use Illuminate\Support\Facades\Image;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

use function Pest\Laravel\delete;

class StudentmanagementController extends Controller
{
    public function index()
    {
        $students = StudentManagement::all();
        return view('students.index', compact('students'));
    }
    public function create()
    {

        return view('students.create');
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'email' => 'required',
            // 'name' => 'required',

            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $students = new studentmanagement;

        $students->name = $request->name;
        $students->email = $request->email;
        $students->phone = $request->phone;
        $students->role = $request->role;
        $students->class = $request->class;


        $image = $request->file('image');
        $img = time() . '.' . $image->getClientOriginalExtension();
        $location = public_path('uploads/images/' . $img);


        $imageManager = ImageManager::gd();

        $image = $imageManager->read($image);

        // resize to 300 x 200 pixel
        $image->resize(50, 50);
        $encoded = $image->toJpeg();
        $encoded->save($location);

        $students->image = $img;
        $students->save();

        session()->flash('success', 'Category has added successfully !!');
        return redirect()->route('students-index');
    }
    public function edit($id)
    {
        $student = studentmanagement::find($id);
        return view('students.edit')->with('student', $student);
    }
    public function update(Request $request, $id)
    {

        $validated = $request->validate([
            'name' => 'required',
            'email' => 'required',
            // 'name' => 'required',

            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $students = studentmanagement::find($id);

        $students->name = $request->name;
        $students->email = $request->email;
        $students->phone = $request->phone;
        $students->role = $request->role;
        $students->class = $request->class;


        $image = $request->file('image');
        $img = time() . '.' . $image->getClientOriginalExtension();
        $location = public_path('uploads/images/' . $img);


        $imageManager = ImageManager::gd();

        $image = $imageManager->read($image);
        // resize to 300 x 200 pixel
        $image->resize(50, 50);
        $encoded = $image->toJpeg();
        $encoded->save($location);

        $students->image = $img;
        $students->save();

        session()->flash('success', 'Category has added successfully !!');
        return redirect()->route('students-index');
    }
    public function delete($id)
    {
        $student = studentmanagement::find($id);
        if (!is_null($student)) {
            $student->delete();
        }
        return back();
    }
}
