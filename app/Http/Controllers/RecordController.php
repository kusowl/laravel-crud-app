<?php

namespace App\Http\Controllers;

use App\Models\Record;
use Illuminate\Http\Request;

class RecordController extends Controller
{
    public function index()
    {
        $records = Record::all();
        return view('record.index', ['records' => $records]);
    }

    public function create()
    {
        return view('record.create');
    }

    public function store(Request $request)
    {
        // Validate
        $validatedData = $request->validate(
            [
                'name' => 'required|max:255|unique:records',
                'email' => 'required|email|max:255|unique:records',
                'phone_no' => 'required|integer|max_digits:15|min_digits:10',
                'role' => 'required|string',
                // TODO I want to add my own validation of role accepted values
                'gender' => 'required|string',
                'date_of_birth' => 'required|date',
                'interests' => 'required|array',
                'profile_image' => 'required|file|mimes:jpg,png,jpeg|max:2048'
            ]
        );
        // Store the file
        if ($request->hasFile('profile_image')) {
            $image_file = $request->file('profile_image');
            $filename = $image_file->getFilename();
            $profile_image_link = $image_file->storeAs('uploads', $filename, 'public');
            $validatedData['profile_image_link'] = $profile_image_link;
        }
        // Store
        $validatedData['interests'] = implode(',', $validatedData['interests']);
        Record::create($validatedData);
        // Redirect
        return to_route('record.index');
    }
}
