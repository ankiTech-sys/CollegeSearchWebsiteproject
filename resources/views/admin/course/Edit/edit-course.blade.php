@extends('layouts.master')

@section('content')
<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">

                {{-- Page Header --}}
                <div class="d-flex justify-content-between align-items-center bg-info-low py-3 px-2 mb-4">
                    <a href="{{ url()->previous() }}" class="neon-pill np-8 btn-sm">
                        <i class="mdi mdi-arrow-left"></i> Back
                    </a>

                    <h4 class="card-title m-0 bg-primary-low p-1" style="font-size: 18px;">
                        <i class="mdi mdi-pencil"></i> Edit Course
                    </h4>
                </div>

                {{-- FORM WRAPPER --}}
                <div class="container position-relative">

                    {{-- ✅ Skeleton Loader --}}
                    <div class="row g-3 skeleton-wrapper">

                        <div class="col-lg-6">
                            <span class="skeleton w-100" style="height:45px;"></span>
                        </div>

                        <div class="col-lg-6">
                            <span class="skeleton w-100" style="height:45px;"></span>
                        </div>
                        <div class="col-lg-6">
                            <span class="skeleton w-100" style="height:45px;"></span>
                        </div>

                        <div class="col-lg-6">
                            <span class="skeleton w-100" style="height:45px;"></span>
                        </div>

                        <div class="col-lg-12 mt-2">
                            <span class="skeleton w-100" style="height:100px;"></span>
                        </div>

                        <div class="col-lg-6 mt-3">
                            <span class="skeleton w-25" style="height:20px;"></span>
                        </div>

                    </div>

                    {{-- ✅ REAL FORM (Hidden Initially) --}}
                    <form action="{{ url('/course/update/'.$course->id) }}" method="POST" enctype="multipart/form-data" class="real-form" style="display:none;">
                        @csrf

                        <div class="row g-3">

                            <div class="col-lg-6">
                                <label class="form-label">Course Name <sup>*</sup></label>
                                <input type="text" name="course_name" 
                                       class="form-control"
                                       value="{{ $course->course_name }}"
                                       placeholder="Enter Course Name"
                                       required>
                            </div>
                        <div class="col-lg-6">
								<label class="form-label">Course Type<sup>*</sup></label>
							@include('admin.globalsetting.components.course-type-impot', ['name' => 'course_type_id', 'required' => 'required', 'selectid' => $course->course_type_id])
							</div>

                            <div class="col-lg-6">
                               <label class="form-label">Eligibility<sup>*</sup></label>
                                <input type="text" name="eligibility" 
                                       class="form-control"
                                       value="{{ $course->eligibility }}"
                                       placeholder="Enter Eligibility"
                                       required>
                            </div>
                            <div class="col-lg-6">
                                <label class="form-label">Sequence <span class="text-secondary">(Optional)</span></label>
                                <input type="text" name="sequence" 
                                       class="form-control"
                                       value="{{ $course->sequence }}"
                                       placeholder="Enter Sequence Like 1, 2, 3">
                            </div>

                            <div class="col-lg-12 mt-2">
                                <label class="form-label">Description <span class="text-secondary">(Optional)</span></label>
                                <textarea name="description" class="form-control" rows="4"
                                          placeholder="Enter Description">{{ $course->description }}</textarea>
                            </div>

                            <div class="col-lg-6 mt-2">
                                <div class="form-check">
                                    <label class="form-check-label" for="Status">
                                        Default Active
                                        <input class="checkbox" 
                                               type="checkbox" 
                                               name="status" 
                                               value="active" 
                                               id="Status"
                                               {{ $course->status == 'active' ? 'checked' : '' }}>
                                    </label>
                                </div>
                            </div>

                        </div>

                        <div class="modal-footer mt-3">
                            <button class="btn btn-secondary" data-bs-dismiss="modal">
                                <i class="fa fa-times"></i> Cancel
                            </button>
                            <button type="submit" class="btn btn-primary submit-btn">
                                <i class="fa fa-save"></i> Update
                            </button>
                        </div>

                    </form>

                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@push('custom-scripts')
<script>
$(document).ready(function() {

    // Show skeleton for 1 second
    setTimeout(function() {

        $('.skeleton-wrapper').fadeOut(200, function() {

            $('.real-form').fadeIn(200);

        });

    }, 800);

});

// ✅ Skeleton On Submit
$(document).on("submit", ".real-form", function () {

    // disable submit button
    $(this).find(".submit-btn").prop("disabled", true).text("Updating...");

    // hide form
    $('.real-form').fadeOut(150);

    // show skeleton
    $('.skeleton-wrapper').fadeIn(150);

});
</script>
@endpush
