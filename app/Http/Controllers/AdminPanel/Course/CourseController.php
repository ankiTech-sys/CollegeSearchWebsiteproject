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
use App\Models\AdminModels\Course\CourseModel;
use App\Http\Requests\Admin\CoursesRequest;
 use Carbon\Carbon;

class CourseController extends Controller
{
    /**
     * Display the course form.
     */
    public function create(): View
    {
		$data=CourseModel::with('courseType')->get();
	
        return view('admin.course.define-course', compact('data'));

    }

    /**
     * Store a new course type.
     */

public function store(CoursesRequest $request)
{
	$validated = $request->validated();
	// Set status value if unchecked
	if (!$request->status) {
		$validated['status'] = 'inactive';
	}
	// Save record
	$saves=CourseModel::create($validated);
	if($saves){
		return back()->with('success', 'Course  created successfully.');
	}else{
		return back()->with('error', 'Failed to create Course.');
	}
	
}

public function edit($id): View
{

	$course = CourseModel::findOrFail($id);

	return view('admin.course.edit.edit-course', compact('course'));
}

public function update(CoursesRequest $request, $id): RedirectResponse
{
    // Find record
    $courseType = CourseModel::findOrFail($id);

    $validated = $request->validated();

    // Checkbox handling: If unchecked, set inactive
    if (!$request->status) {
        $validated['status'] = 'inactive';
    }

    // Update record
    $courseType->update($validated);

    return redirect()->route('course.create')->with('success', 'Course updated successfully.');
}

public function destroy($id): RedirectResponse
{
	$course = CourseModel::findOrFail($id);
	$course->delete();

	return redirect()->route('course.create')->with('success', 'Course deleted successfully.');

}
}	