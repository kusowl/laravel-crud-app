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
        $validatedData = $this->validate($request);

        // Store the file
        if ($request->hasFile('profile_image')) {
            $validatedData['profile_image_link'] = $this->uploadImage(
                $request->file('profile_image'));
        }
        // Format the checkboxes
        $validatedData['interests'] = implode(',', $validatedData['interests']);

        Record::create($validatedData);
        return to_route('record.index');
    }

    public function edit(string $id)
    {
        $record = Record::findOrFail($id);

        return view('record.update', ['record' => $record]);
    }

    public function update(Request $request, string $id)
    {
        $validatedData = $this->validate($request, image_required: false);

        // Check if user uploaded a new profile photo
        if ($request->hasFile('profile_image')) {
            $validatedData['profile_image_link'] = $this->uploadImage(
                $request->file('profile_image'));
        }

        // Format the checkboxes
        $validatedData['interests'] = implode(',', $validatedData['interests']);

        ds($validatedData);
        $record = Record::find($id);
        $record->update($validatedData);

        return to_route('record.index');
    }

    private function validate(Request $request, $image_required = true): array
    {
        $image_rule = $image_required ? 'required|' : '';
        $rules =
            [
                'name' => 'required|max:255',
                'email' => 'required|email|max:255',
                'phone_no' => 'required|integer|max_digits:15|min_digits:10',
                'role' => 'required|string',
                // TODO I want to add my own validation of role accepted values
                'gender' => 'required|string',
                'date_of_birth' => 'required|date',
                'interests' => 'required|array',
                'profile_image' => $image_rule.'file|mimes:jpg,png,jpeg|max:2048'
            ];

        return $request->validate($rules);
    }

    private function uploadImage($file)
    {
        $filename = $file->getFilename();
        return $file->storeAs('uploads', $filename, 'public');
    }

    public function destroy(string $id)
    {
        Record::find($id)->delete();
        return to_route('record.index');
    }
}
