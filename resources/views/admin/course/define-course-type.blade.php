@extends('layouts.master')



@section('content')
@include('layouts.validation-error-c')
<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card ">
            <div class="card-body">

                {{-- Buttons inside card --}}
                <div class="d-flex justify-content-between mb-3">
                    <div>
                        <a href="{{ url()->previous() }}" class="neon-pill np-8  btn-sm btn-sm">
                            <i class="mdi mdi-arrow-left"></i> Back
                        </a>
                    </div>
                    <div>
                     <a href="#" class="neon-pill bg-primary-low a btn-sm me-2" data-bs-toggle="modal" data-bs-target="#addCourseTypeModal">
   					 <i class="mdi mdi-plus"></i> Add New
					</a>

                        <button class=" neon-pill bg-danger-low btn-sm" id="exportBtn">
                            <i class="mdi mdi-file-export"></i> Export
                        </button>
                    </div>
                </div>

                {{-- Table --}}
                <table id="universalTable" class="table table-striped table-bordered w-100">
                    <thead class="bg-info text-light">
                        <tr>
                            <th>#</th>
                            <th>Type Name</th>
                            <th>Sequence</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Skeleton Rows --}}
                        @for ($i = 0; $i < 10; $i++)
                        <tr class="skeleton-row">
                            <td><span class="skeleton">&nbsp;</span></td>
                            <td><span class="skeleton">&nbsp;</span></td>
                            <td><span class="skeleton">&nbsp;</span></td>
                            <td><span class="skeleton">&nbsp;</span></td>
                            <td><span class="skeleton">&nbsp;</span></td>
                            <td><span class="skeleton">&nbsp;</span></td>
                        </tr>
                        @endfor
						@if( isset($data) &&$data->isNotEmpty())
						@foreach($data as $ac)
				
						<tr class="real-row">
							<td>{{ $loop->iteration }}</td>
							<td>{{ $ac->course_type }}</td>
							<td>{{ $ac->sequence }}</td>
							<td>{{ $ac->description }}</td>
							<td>
								@if($ac->status=='active')
								<span class="badge bg-success-low text-success p-2 rounded-pill">Active</span>
								@else
								<span class="badge bg-danger-low text-danger p-2 rounded-pill">Inactive</span>
								@endif
							</td>
						<td class="text-center">	<div class="dropdown  rounded-pill">
            <button class="btn-sm neon-pill  bg-info dropdown-toggle" type="button" id="dropdownMenuOutlineButton6" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="mdi mdi-format-list-bulleted"></i> Action </button>
            <div class="dropdown-menu p-1 bg-light" aria-labelledby="dropdownMenuOutlineButton6">
              <h6 class="dropdown-header"></h6>
              <a class="dropdown-item text-info bg-info-low" href="#"><i class="mdi mdi-eye "></i> View</a>
              <a class="dropdown-item text-success bg-success-low mt-1" href="{{ url('course/course-type/edit/'.$ac->id) }}"> <i class="mdi  mdi-lead-pencil"></i> Edit</a>
              <a class="dropdown-item text-danger bg-danger-low mt-1 delete-confirm" href="{{url('course/course-type/destroy/'.$ac->id)  }}"><i class="mdi mdi-delete"></i> Delete</a>

            </div>
          </div></td>
						</tr>
						@endforeach
						@endif
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="addCourseTypeModal" tabindex="-1" aria-labelledby="addCourseTypeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header bg-secondary">
                <div class="d-flex align-items-center">
                    <i class="fa fa-plus fa-lg text-primary"></i>
                    <div class="ms-3">
                        <h5 class="modal-title m-0"><b> <i class="mdi fw-bold mdi-plus"></i> Add New Course Type</b></h5>
                        <p class="text-muted small m-0" style="padding-left: 25px;">Manage Course Type</p>
                    </div>
                </div>

                <button type="button" class="btn-close" data-bs-dismiss="modal" style="font-weight: bold;"><i class="mdi text-dark mdi-close-circle-outline"></i></button>
            </div>

            <form action="{{ url('/course/course-type/store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="modal-body ">

                    <div class="row g-3">

                        <div class="col-lg-6">
                            <label class="form-label">Course Type <sup>*</sup></label>
                            <input type="text" name="course_type" class="form-control" placeholder="Enter Course Type" required>
                        </div>

                        <div class="col-lg-6 ">
                            <label class="form-label">Sequence <span class="text-secondary">(Optional)</span></label>
                            <input type="text" name="sequence" class="form-control  input-sm"
                                   placeholder="Enter Sequence Like 1, 2, 3" >
                        </div>

                        <div class="col-lg-12 mt-2">
                            <label class="form-label">Description <span class="text-secondary">(Optional)</span></label>
                            <textarea name="description" class="form-control" rows="4" placeholder="Enter Description" ></textarea>
                        </div>

                     <div class="col-lg-6 mt-2">
    <div class="form-check">
		<label class="form-check-label" for="Status">
			Default Active 
			<input class="checkbox" type="checkbox" name="status" value="active" id="Status">
        </label>
	
		
    </div>
</div>


                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fa fa-times"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-plus"></i> Save
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection

@push('plugin-scripts')
<script src="/assets/plugins/chartjs/chart.min.js"></script>
<script src="/assets/plugins/jquery-sparkline/jquery.sparkline.min.js"></script>

@endpush



