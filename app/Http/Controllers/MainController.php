<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blogs;
use App\Models\Users;
use Illuminate\Support\Facades\Mail;
use App\Models\Contact;
use App\Mail\ContactFormMail;

class MainController extends Controller
{

    public function index()
    {

        return view('index');
    }

    public function about()
    {

        return view('about');
    }

    public function contact()
    {

        return view('contact');
    }

    public function client()
    {

        return view('client');
    }

    public function web()
    {

        return view('web');
    }

    public function seo()
    {

        return view('seo');
    }

    public function  googleads()
    {

        return view('googleads');
    }


    public function  socialmedia()
    {

        return view('socialmedia');
    }

    public function  lead()
    {

        return view('lead');
    }

    public function  personal()
    {

        return view('personal');
    }

    public function  brand()
    {

        return view('brand');
    }

    public function  influence()
    {

        return view('influence');
    }

    public function  animation()
    {

        return view('animation');
    }

    public function  explainervideo()
    {

        return view('explainervideo');
    }



        public function  login()
    {

        return view('login');
    }
         public function  service()
    {

        return view('service');
    }


       public function blog() {

  $blog = Blogs::orderBy('id', 'desc')->get();
        return View('blog',compact('blog'));
       }

 public function viewblog($id) {
    $blogs = Blogs::findOrFail($id);
    return view('viewblog', compact('blogs'));
}



 public function loginadmin(Request $request)
{
    $user = Users::where('email', $request->input('email'))->first();

    if ($user && $request->input('password') === $user->password) {

        session()->put('id', $user->id);

        if ($user->id == 1) {
            return redirect('/admin');
        }
        }
          else {
            return redirect('/');

    }
    }


     public function  thankyou() {


    return view('thankyou');
 }


public function send(Request $request)
{
    $data = $request->all();

    $contact = new Contact();

$contact->f_name = $data['f_name'];
$contact->l_name = $data['l_name'];
$contact->company_name = $data['company_name'];
$contact->email = $data['email'];
$contact->mobile = $data['mobile'];
$contact->country = $data['country'];
$contact->weburl = $data['weburl'] ?? null;
$contact->project_detail = $data['project_detail'];

$contact->save();

    Mail::to('pdwebads@gmail.com')->send(new ContactFormMail($data));

    return redirect()->back()->with('success', 'Your message has been sent!');
}

}
