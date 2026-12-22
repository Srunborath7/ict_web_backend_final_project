<?php

namespace App\Http\Controllers;

use App\Models\Courses;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(){
        $courses = Courses::all();
        return view('admin.course', compact('courses'));
    }
    public function store(Request $request){
        $validate = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:courses,slug',
            'status' => 'required|boolean',
        ]);

        Courses::create([
            'name' => $validate['name'],
            'slug' => $validate['slug'],
            'status' => $validate['status']
        ]);
        return redirect()->route('courses') -> with('success', 'Course created successfully.');
    }

    public function update(Request $request, $id){
        $validate = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:courses,slug,' . $id,
            'status' => 'required|boolean',
        ]);

        $course = Courses::findOrFail($id);
        $course->update([
            'name' => $validate['name'],
            'slug' => $validate['slug'],
            'status' => $validate['status']
        ]);
        return redirect()->route('courses') -> with('success', 'Course updated successfully.');
    }

    public function destroy($id){
        $course = Courses::findOrFail($id);
        $course->delete();
        return redirect()->route('courses') -> with('success', 'Course deleted successfully.');
    }
}
