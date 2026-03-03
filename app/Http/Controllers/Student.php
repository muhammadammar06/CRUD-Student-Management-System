<?php

namespace App\Http\Controllers;

use App\Models\Student as ModelsStudent;
use Illuminate\Http\Request;

class Student extends Controller
{
    function studentsList()
    {
        $students = ModelsStudent::paginate(5);
        return view('students', ['students' => $students]);
    }

    function postDelete(Request $req)
    {
        $id = $req->id;
        $post = ModelsStudent::find($id); // Find the record with ID 1
        if ($post) {
            $post->delete(); // Delete the record and fire model events
            return redirect('/');
        }
        return redirect('/');
    }

    function getUpdate($id)
    {
        $post = ModelsStudent::find($id);
        if ($post) {
            return view('update', ['student' => $post]);
        }
    }

    function postUpdate(Request $req)
    {
        $student = ModelsStudent::find($req->studentid);
        $student->studentname = $req->studentname;
        $student->class = $req->class;
        $student->email = $req->email;
        $student->school  = $req->school;

        // Save to database
        $student->update($req->only(['studentname', 'class', 'email', 'school']));

        // Redirect back or to a list page
        return redirect('/')->with('success', 'Student updated successfully!');
    }

    function getAdd()
    {
        return view('add');
    }

    function postAdd(Request $req)
    {
        $student = new ModelsStudent;
        $student->studentname = $req->studentname;
        $student->class = $req->class;
        $student->email = $req->email;
        $student->school = $req->school;
        $student->save();

        return redirect("/");
    }


    function postSearch(Request $req)
    {
        $search = $req->search;
        $students = ModelsStudent::when($search, function ($query, $search) {
            return $query->where('studentname', 'like', "%{$search}%")
                ->orWhere('class', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('school', 'like', "%{$search}%");
        })->paginate(1);
        return view('students', ['students' => $students]);
    }
}
