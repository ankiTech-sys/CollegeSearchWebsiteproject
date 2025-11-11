<?php

namespace App\Http\Controllers\AdminPanel\Course;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use App\Http\Controllers\Controller;
use App\Models\AdminModels\GlobalSetting\AcademicSessionModel;
use App\Models\AdminModels\Course\CourseTypeModel;
 use Carbon\Carbon;

class CourseTypeController extends Controller
{
    /**
     * Display the course type form.
     */
    public function create(): View
    {
		
		$data=CourseTypeModel::all();
        return view('admin.course.define-course-type', compact('data'));
       
    }

    /**
     * Store a new course type.
     */

public function store(Request $request)
{
	// Validate input
	$validated = $request->validate([
		'course_type'      => ['required', 'string', 'max:100'],
		'sequence'        => ['required', 'integer'],
		'description'     => ['nullable', 'string', 'max:255'],
		'status'          => ['nullable', 'in:active,inactive'],
	]);

	// Set status value if unchecked
	if (!$request->status) {
		$validated['status'] = 'inactive';
	}
	
	// Save record
	$saves=CourseTypeModel::create($validated);
	if($saves){
		return back()->with('success', 'Course Type created successfully.');
	}else{
		return back()->with('error', 'Failed to create Course Type.');
	}
	
}

public function edit($id): View
{

	$courseType = CourseTypeModel::findOrFail($id);
	
	return view('admin.course.edit.edit-course-type', compact('courseType'));
}

public function update(Request $request, $id): RedirectResponse
{
    // Find record
    $courseType = CourseTypeModel::findOrFail($id);

    // Merge values if you want to transform or set defaults before validation
    // Example: if sequence is empty, set it null
    $request->merge([
        'sequence' => $request->sequence ?? null,
    ]);

    // Validate input
    $validated = $request->validate([
        'course_type' => ['required', 'string', 'max:100'],
        'sequence'    => ['nullable', 'integer'],
        'description' => ['nullable', 'string', 'max:255'],
        'status'      => ['nullable', 'in:active,inactive'],
    ]);

    // Checkbox handling: If unchecked, set inactive
    if (!$request->status) {
        $validated['status'] = 'inactive';
    }

    // Update record
    $courseType->update($validated);

    return redirect()->route('course-type.create')->with('success', 'Course Type updated successfully.');
}

public function destroy($id): RedirectResponse
{
	$courseType = CourseTypeModel::findOrFail($id);
	$courseType->delete();

	return redirect()->route('course-type.create')->with('success', 'Course Type deleted successfully.');

}
}	