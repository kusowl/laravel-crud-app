<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RecordController extends Controller
{
    //
    public function create()
    {
        return view('record.create');
    }

    public function store(Request $request)
    {
        // Validate
        $validatedData  = $request->validate(
          [
              'name' => 'required|max:255|unique:records',
              'email' => 'required|email|max:255|unique:records',
              'phone_no' => 'required|integer|max_digits:15|min_digits:10',
              'role' => 'required|string',
              // TODO I want to add my own validation of role accepted values
              'gender' => 'required|string',
              'date_of_birth' => 'required|date',
              'interests' => 'required|array',
              'profile_image_link' => 'string'
          ]
        );
        // Store

        // Redirect
        ds($request);
    }
}
