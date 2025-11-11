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
                        <i class="mdi mdi-pencil"></i> Edit Academic Session
                    </h4>
                </div>

                {{-- ✅ FORM WRAPPER --}}
                <div class="container position-relative">

                    {{-- ✅ SKELETON LOADER --}}
                    <div class="row g-3 skeleton-wrapper">

                        <div class="col-lg-12">
                            <span class="skeleton w-100" style="height: 45px;"></span>
                        </div>

                        <div class="col-lg-6 mt-2">
                            <span class="skeleton w-100" style="height: 45px;"></span>
                        </div>

                        <div class="col-lg-6 mt-2">
                            <span class="skeleton w-100" style="height: 45px;"></span>
                        </div>

                        <div class="col-lg-6 mt-3">
                            <span class="skeleton w-25" style="height: 20px;"></span>
                        </div>
                        <div class="col-lg-6 mt-3">
                            <span class="skeleton w-25" style="height: 20px;"></span>
                        </div>
                    </div>
					<form method="POST" action="{{ url('/academic-year/update/'.$academicYear->id) }}">
					@csrf
                    {{-- ✅ REAL FORM (HIDDEN UNTIL LOADED) --}}
                    <div class="row g-3 real-form" style="display: none;">

                        <div class="col-lg-12">
                            <label class="form-label">Academic Session <sup>*</sup></label>
                            <input type="text" name="academic_session" class="form-control" value="{{ $academicYear->academic_session }}"
                                   placeholder="Enter Academic Session Like : 2019-2020" required>
                        </div>

                        <div class="col-lg-6 mt-2">
                            <label class="form-label">Academic Session Start Date <sup>*</sup></label>
                            <input type="text" name="start_date" class="form-control datepicker" value="{{ nowdate($academicYear->start_date, 'd-m-Y') }}"
                                   placeholder="Enter Session Start Date (dd-mm-yyyy)" required>
                        </div>

                        <div class="col-lg-6 mt-2">
                            <label class="form-label">Academic Session End Date <sup>*</sup></label>
                            <input type="text" name="end_date" class="form-control datepicker" value="{{ nowdate($academicYear->end_date, 'd-m-Y') }}"
                                   placeholder="Enter Session End Date (dd-mm-yyyy)" required>
                        </div>

                        <div class="col-lg-6 mt-2">
                            <div class="form-check">
                                <label class="form-check-label" for="default_at">
                                    Default Active <sup>*</sup>
                                    <input class="checkbox" type="checkbox" {{ $academicYear->default_at=="yes"? "checked":'' }} name="default_at" value="yes" id="default_at">
                                </label>
                            </div>
                        </div>
						
                        <div class="col-lg-6 mt-2">
                            <button type="submit" class="btn btn-primary default-hover bg-success-low mt-2">
								<i class="fa fa-plus"></i> Update
							</button>
                        </div>
						
                    </div>
					</form>

                </div> {{-- container end --}}

            </div>
        </div>
    </div>
</div>
@endsection

@push('plugin-scripts')
<script src="/assets/plugins/chartjs/chart.min.js"></script>
<script src="/assets/plugins/jquery-sparkline/jquery.sparkline.min.js"></script>
@endpush

@push('custom-scripts')
<script>
$(document).ready(function() {

    // show skeleton for 2 seconds
    setTimeout(function() {

        // hide skeleton
        $('.skeleton-wrapper').fadeOut(200, function() {

            // show real form
            $('.real-form').fadeIn(200);

            // flatpickr init
            flatpickr(".datepicker", {
                dateFormat: "d-m-Y",
                altInput: true,
                altFormat: "d-m-Y",
                allowInput: true
            });

        });

    }, 1000);

});

// ✅ Skeleton on Form Submit
$(document).on("submit", "form", function () {

    // disable button
    $(this).find("button[type='submit']").prop("disabled", true).text("Updating...");

    // hide real form
    $('.real-form').fadeOut(150);

    // show skeleton
    $('.skeleton-wrapper').fadeIn(150);

});

</script>

@endpush
