<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use App\Models\Blogs;
use App\Models\Contact;

class Admincontroller extends Controller
{

    public function  admin()
    {

            if (session()->get('id') == 1) {
          $blogCount = Blogs::count();
           $mailCount = Contact::count();

           return view('adminlayout.adminindex', [
            'blogCount' => $blogCount,
            'mailCount' => $mailCount,
        ]);
    } else {
        return redirect()->back();
    }
    }

        public function  adminblogs()
    {

         if (session()->get('id') == 1) {
        return view('adminlayout.blogs');
    } else {
        return redirect()->back();
    }
    }


        public function  adminmail()
    {
  if (session()->get('id') == 1) {
        $contacts = Contact::orderBy('created_at', 'desc')->get();
        return view('adminlayout.mail', compact('contacts'));
    } else {
        return redirect()->back();
    }
    }


    public function store(Request $request)
{
   $validate = Validator::make($request->all(), [
     'title' => 'required|string|max:255',
        'blogcontent' => 'required|string',
        'content' => 'required|string',
        'blogimg' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
]);


  if ($validate->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validate->messages(),
            ]);

        }
    $filename = null;
    if ($request->hasFile('blogimg')) {
        $file = $request->file('blogimg');
        $filename = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('blog-images'), $filename);
    }

    $blog = new Blogs;
    $blog->title = $request->title;
    $blog->short_description = $request->blogcontent;
    $blog->content = $request->content;
    $blog->image = $filename;
    $blog->save();

    return response()->json(['status' => 200,

    'Message' => "Blog added successfully"
]);

}
public function upload(Request $request)
{
    if ($request->hasFile('upload')) {
        $file = $request->file('upload');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('uploads'), $filename);

        $url = asset('uploads/' . $filename);

        return response()->json(['url' => $url]);
    }

    return response()->json(['error' => 'No file uploaded.'], 400);
}

  public function fetch()
    {
        $data = Blogs::all();
        return response()->json($data);
    }

 public function destroy($id)
    {

        $employee = Blogs::find($id);
        if ($employee) {
            $path = 'uploads/employees/{id}' . $employee->image;
            if (File::exists($path)) {
                File::delete($path);
            }

            $employee->delete();
            return response()->json([
                'status' => 200,
                'message' => 'Employee data successfully deleted'
            ]);
        } else {

            return response()->json([
                'status' => 404,
                'message' => 'Employee data not found'
            ]);
        }
    }


    public function logout()
{
    session()->forget('id');
    return redirect('/');
}



}
