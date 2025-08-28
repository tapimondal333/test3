<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class PublicController extends Controller
{
     public function about(){
        return view('layout.about');
    }


    public function courses(){
        $courses = \App\Models\Course::paginate(10);
        return view('layout.courses', ['courses' => $courses]);
    }


    public function coursesShow($encryptedId) // when using {course:slug} in route
                {
           $id = Crypt::decrypt($encryptedId);
           $course = Course::findOrFail($id);
           $course->increment('views');
         return view('layout.coursesShow', ['course' => $course]);

    }


    public function contact(){
        return view('layout.contact');
    }


    public function storeContact(Request $request){
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|max:1000',
        ]);

        $contact = new Contact;
        $contact->name = $request->name;
        $contact->email = $request->email;
        $contact->message = $request->message;
        $contact->save();

        return redirect()->route('home')->with('success', 'Your message has been sent successfully.');
    }

   
}
