<?php

namespace App\Http\Controllers;

use App\Models\Comment as ModelsComment;
use Dom\Comment;
use Illuminate\Http\Request;

class StudentController extends Controller
{

    public function index()
    {
        $data = ModelsComment::all();
        return $data;
    }
    public function AddStudent(Request $request)
    {
        $student = new ModelsComment();
        $student->content = $request->content;
        $student->author = $request->author;
        $student->copy_from = $request->copy_from;
        $student->save();
        // return $request->input();
    }

     public function StudentUpdate(Request $request)
    {
        // return "Update API is called";
        $student = ModelsComment::find($request->id);
        $student->content = $request->content;
        $student->author = $request->author;
        $student->copy_from = $request->copy_from;
        $student->save();
        // return $request->input();
    }
      public function StudentDelete(Request $request)
    {
        // return "Update API is called";
        $student = ModelsComment::find($request->id);
        $student->delete();
        // return $request->input();
    }

      public function StudentsSearch($name)
    {
        // return $name;
        return "Search Api is called";
       
        // return $request->input();
    }
    
}
