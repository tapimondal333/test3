<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Course;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class AdminController extends Controller
{
    public function admin()
    {
        return view('Dashboard.index'); // Assuming you have a view for the admin dashboard
    }

    public function courses()
    {
        return view('Dashboard.courses', ['courses' => Course::paginate(4)]); // Assuming you have a view for listing courses
    }

    public function createCourse()
    {
        return view('Dashboard.createCourse'); // Assuming you have a view for creating a course
    }

    public function storeCourse(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:webp,avif,jpeg,png,jpg,gif|max:2048',
            'name' => 'required|string|max:255',
            'price' => 'required|string|max:255',
            'offerPrice' => 'required|string|max:255',
        ]);

        $course = new Course();
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $filename);
            $course->image = $filename;
        }
        $course->name = $request->input('name');
        $course->price = $request->input('price');
        $course->offerPrice = $request->input('offerPrice');
        $course->save();

        return redirect()->route('courses.index')->with('success', 'Course created successfully.');
    }

    public function editCourse($encryptedId)
    {
        $id = Crypt::decrypt($encryptedId);
        $course = Course::findOrFail($id);
        return view('Dashboard.editCourse', ['course' => $course]); // Assuming you have a view for editing a course
    }

    public function updateCourse(Request $request, $encryptedId)
    {
        $id = Crypt::decrypt($encryptedId);
        $request->validate([
            'image' => 'required|image|mimes:webp,avif,jpeg,png,jpg,gif|max:2048',
            'name' => 'required|string|max:255',
            'price' => 'required|string|max:255',
            'offerPrice' => 'required|string|max:255',
        ]);

        $course = Course::findOrFail($id);
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $filename);
            $course->image = $filename;
        }
        $course->name = $request->name;
        $course->price = $request->price;
        $course->offerPrice = $request->offerPrice;
        $course->save();

        return redirect()->route('courses.index')->with('success', 'Course updated successfully.');
    }

    public function deleteCourse($encryptedId)
    {
        $id = Crypt::decrypt($encryptedId);
        $course = Course::findOrFail($id);
        $course->delete();

        return redirect()->route('courses.index')->with('success', 'Course deleted successfully.');
    }

    public function employees()
    {
        // Assuming you have a view for listing employees
        $users = User::where('usertype', 'admin')->paginate(4);
        return view('Dashboard.employees', ['employees' => $users]); // Adjust the view name as necessary
    }

    public function editEmployee($encryptedId)
    {
        $id = Crypt::decrypt($encryptedId);
        $employee = User::findOrFail($id);
        return view('Dashboard.editEmployee', ['employee' => $employee]); // Assuming you have a view for editing an employee
    }

    public function updateEmployee(Request $request, $encryptedId)
    {
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'password' => 'required|string',
            // Add other validation rules as necessary
        ]);
        $id = Crypt::decrypt($encryptedId);
        $employee = User::findOrFail($id);
        $employee->name = $request->name;
        $employee->email = $request->email;
        $employee->password = bcrypt($request->password);
        // Update other fields as necessary
        $employee->save();

        return redirect()->route('employees.index')->with('success', 'Employee updated successfully.');
    }

    public function deleteEmployee($encryptedId)
    {
        $id = Crypt::decrypt($encryptedId);
        $employee = User::findOrFail($id);
        $employee->delete();

        return redirect()->route('employees.index')->with('success', 'Employee deleted successfully.');
    }

    public function users()
    {
        // Assuming you have a view for listing users
        $users = User::where('usertype', 'user')->paginate(4);
        return view('Dashboard.users', ['users' => $users]); // Adjust the view name as necessary
    }

    public function editUser($encryptedId)
    {
        $id = Crypt::decrypt($encryptedId);
        $user = User::findOrFail($id);
        return view('Dashboard.editUser', ['user' => $user]); // Assuming you have a view for editing a user
    }

    public function updateUser(Request $request, $encryptedId)
    {
        $id = Crypt::decrypt($encryptedId);
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'password' => 'required|string',
            // Add other validation rules as necessary
        ]);

        $user = User::findOrFail($id);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = bcrypt($request->password);
        // Update other fields as necessary
        $user->save();

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    public function deleteUser($encryptedId)
    {
        $id = Crypt::decrypt($encryptedId);
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }

    public function contacts()
    {
        // Assuming you have a view for listing contacts
        return view('Dashboard.contacts', ['requests' => Contact::paginate(4)]); // Adjust the view name as necessary
    }

    public function deleteContact($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();

        return redirect()->route('contacts.index')->with('success', 'Contact request deleted successfully.');
    }
}
