<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use App\Http\Controllers\Controller;
use App\Models\AdminModels\GlobalSetting\AcademicSessionModel;
 use Carbon\Carbon;

class AcademicYearController extends Controller
{
    /**
     * Display the academic year form.
     */
    public function create(): View
    {
		$data=AcademicSessionModel::all();
        return view('admin.globalsetting.define-academic-year', compact('data'));
    }

    /**
     * Store a new academic year.
     */

public function store(Request $request)
{
    // Convert date values using Carbon
    $request->merge([
        'start_date' => Carbon::createFromFormat('d-m-Y', $request->start_date)->format('Y-m-d'),
        'end_date'   => Carbon::createFromFormat('d-m-Y', $request->end_date)->format('Y-m-d'),
    ]);

    // Validate input
    $validated = $request->validate([
        'academic_session' => ['required', 'string', 'max:20'],
        'start_date'       => ['required', 'date'],
        'end_date'         => ['required', 'date'],
        'default_at'       => ['nullable', 'in:yes,no'],
    ]);

    // Set default_at value if unchecked
    if (!$request->default_at) {
        $validated['default_at'] = 'no';
    } else {
        // If new record is set as default, set all other records to 'no'
        AcademicSessionModel::where('id', '!=', null)->update(['default_at' => 'no']);
        $validated['default_at'] = 'yes';
    }

    // Save record
    $saves = AcademicSessionModel::create($validated);

    if ($saves) {
        return back()->with('success', 'Academic Year created successfully.');
    } else {
        return back()->with('error', 'Failed to create Academic Year.');
    }
}

public function edit($id): View
{
	
	$academicYear = AcademicSessionModel::findOrFail($id);
	return view('admin.globalsetting.edit.edit-academic-session', compact('academicYear'));
}

public function update(Request $request, $id): RedirectResponse
{
    $academicYear = AcademicSessionModel::findOrFail($id);

    // Convert date values using Carbon
    $request->merge([
        'start_date' => Carbon::createFromFormat('d-m-Y', $request->start_date)->format('Y-m-d'),
        'end_date'   => Carbon::createFromFormat('d-m-Y', $request->end_date)->format('Y-m-d'),
    ]);

    // Validate input
    $validated = $request->validate([
        'academic_session' => ['required', 'string', 'max:20'],
        'start_date'       => ['required', 'date'],
        'end_date'         => ['required', 'date'],
        'default_at'       => ['nullable', 'in:yes,no'],
    ]);

    // Set default_at value if unchecked
    if (!$request->default_at) {
        $validated['default_at'] = 'no';
    } else {
        // If current record is set as default, set all other records to 'no'
        AcademicSessionModel::where('id', '!=', $id)->update(['default_at' => 'no']);
    }

    // Update the current record
    $academicYear->update($validated);

    return redirect()->route('academic-year.create')
                     ->with('success', 'Academic Year updated successfully.');
}

public function destroy($id): RedirectResponse
{
	$academicYear = AcademicSessionModel::findOrFail($id);
	$academicYear->delete();

	return redirect()->route('academic-year.create')->with('success', 'Academic Year deleted successfully.');

}
}	