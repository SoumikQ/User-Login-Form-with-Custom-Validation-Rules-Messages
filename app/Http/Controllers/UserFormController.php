<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserFormController extends Controller
{
    function addUser(Request $req)
    {
        echo "User added successfully";
        echo "User Name : " . $req->username;
        echo "<br>";
        echo "User Email : " . $req->useremail;
        echo "<br>";
        echo "User Password : " . $req->userpassword;
        echo "<br>";
        echo "User City : " . $req->usercity;

        $req->validate([
            'username' => 'required|min:3|max:8',
            'useremail' => 'required|email',
            'userpassword' => 'required|min:6',
            'usercity' => 'required|in:Delhi,Mumbai,Chennai,Hyderabad,Kolkata'
            ],[
                'username.required' => 'Username is required',
                'username.min' => 'Username must be at least 3 characters',
                'username.max' => 'Username must not exceed 8 characters',
                'useremail.required' => 'Email is required',
                'useremail.email' => 'Email must be a valid email address',
                'userpassword.required' => 'Password is required',
                'userpassword.min' => 'Password must be at least 6 characters',
                'usercity.required' => 'City is required',
                'usercity.in' => 'City must be one of the following: Delhi, Mumbai, Chennai, Hyderabad, Kolkata'
            ]);
    }
}
