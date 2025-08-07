<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function register(Request $request)
    {

        // Log::info('User registration request received', [
        //     'request_data' => $request->all()
        // ]);
    //     incomingFields = $request -> validate([

    //         ID => ['required', min => 1, max => 3],
    //         fname => ['required', min => 5, max => 20],
    //         lname => ['required', min => 5, max => 20],
    //         email => ['required', min => 10, max => 20],
    //         phone => ['required', min => 10, max => 20],
    //         dateofbirth => ['required', min => 10, max => 15],
    //         gender => ['required', min => 5, max => 10],
    //         course => ['required', min => 15, max => 20],
    //         status => ['required', min => 5, max => 10],
    //         created_at => ['required', min => 5, max => 10],
    //         updated_at => ['required', min => 5, max => 10]

    //     ]);

    //  return "Hello from our controller";
    }


    public function showStudent()
    {
        $student=DB::table('student')->get();
        return view('welcome',compact('student'));
    }

}
