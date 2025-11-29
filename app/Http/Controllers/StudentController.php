<?php

namespace App\Http\Controllers;

use App\Models\Comment as ModelsComment;
use Dom\Comment;
use Illuminate\Auth\Events\Validated;
use Illuminate\Contracts\Support\ValidatedData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StudentController extends Controller
{

    public function index()
    {
        $data = ModelsComment::all();
        return $data;
    }
    public function AddStudent(Request $request)
    {
        $rules = array(
            'author' => 'required|min:2|max:15',
            'content' => 'required|min:5|max:255',
            'copy_from' => 'required|min:2|max:50',
        );
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return "Error Found Why ";
        } else {
            $student = new ModelsComment();
            $student->content = $request->content;
            $student->author = $request->author;
            $student->copy_from = $request->copy_from;
            $student->save();

            // return $request->input();
        }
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
        $student = ModelsComment::where('author', 'like', '%' . $name . '%')->get();
        if ($student) {
            return ['result' => $student];
        } else {
            return ['result' => 'No Data Found'];
        }
        // return "Search Api is called" . $name;

        // return $request->input();
    }
}
