<?php

namespace App\Http\Controllers;
use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index()
        {
        $teachers = Teacher::orderBy('tid', 'asc')->paginate(10);
        return view('teachers.index', compact('teachers'));
    }
    public function create()
    {
        return view('teachers.create');
    }


    public function store(Request $request)
    {
        Teacher::create($request->all());
        return redirect()->route('teachers.index');
    }


    public function show($tid)
        {
            $teacher = Teacher::findOrFail($tid);
            return view('teachers.show', compact('teacher'));
        }


        public function edit($tid)
        {
            $teacher = Teacher::findOrFail($tid);
            return view('teachers.edit', compact('teacher'));
        }


        public function update(Request $request, $tid)
        {
            $teacher = Teacher::findOrFail($tid);  // fetch by tid
        
            // Validate the data
            $validated = $request->validate([
                'full_name' => 'required|string|max:255',
                'gender'    => 'required|in:male,female',
                'degree'    => 'required|string|max:100',
                'tel'       => 'nullable|string|max:20',
            ]);
        
            $teacher->update($validated);  // mass assign validated data
        
            return redirect()->route('teachers.index')->with('success', 'Teacher updated successfully!');
        }


        public function destroy($tid)
        {
            $teacher = Teacher::findOrFail($tid); // find by primary key
            $teacher->delete(); // delete the record
        
            return redirect()->route('teachers.index')
                             ->with('success', 'Teacher deleted successfully!');
        }
}
