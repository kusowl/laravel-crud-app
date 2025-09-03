<?php

namespace App\Http\Controllers;

use App\Models\Record;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RecordController extends Controller
{
    public function index()
    {
        if (Auth::check()) {
            $userName = Auth::user()->name;
            $records = Record::all();

            return view('record.index', ['records' => $records, 'username' => $userName]);
        } else {
            return to_route('login');
        }
    }

    public function create()
    {
        return view('record.create');
    }

    public function store(Request $request)
    {
        $validatedData = request()->validate($request);

        // Store the file
        if ($request->hasFile('profile_image')) {
            $validatedData['profile_image_link'] = Record::uploadImage(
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
        $validatedData = request()->validate($request, image_required: false);

        // Check if user uploaded a new profile photo
        if ($request->hasFile('profile_image')) {
            $validatedData['profile_image_link'] = Record::uploadImage(
                $request->file('profile_image'));
        }

        // Format the checkboxes
        $validatedData['interests'] = implode(',', $validatedData['interests']);

        ds($validatedData);
        $record = Record::find($id);
        $record->update($validatedData);

        return to_route('record.index');
    }

    public function destroy(string $id)
    {
        Record::find($id)->delete();

        return to_route('record.index');
    }
}
