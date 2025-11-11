@extends('layouts.master')

@section('content')

<style>
    .section-card {
        border-radius: 12px;
        border: 1px solid #e8e8e8;
        transition: .2s;
    }
    .section-card:hover {
        box-shadow: 0 6px 18px rgba(0,0,0,0.08);
    }
    .section-title {
        font-size: 18px;
        font-weight: 600;
        color: #1c1c1c;
        margin-bottom: 6px;
    }
    .section-subtitle {
        font-size: 13px;
        color: #6c757d;
        margin-bottom: 16px;
    }
</style>

<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">

               {{-- Page Header --}}
<div class="d-flex justify-content-between align-items-center bg-info-low py-3 px-2 mb-4">
    
    <a href="{{ url()->previous() }}" class="neon-pill np-8 btn-sm">
        <i class="mdi mdi-arrow-left"></i> Back
    </a>
    <h4 class="card-title  m-0 bg-primary-low p-1" style="font-size: 18px;">
        <i class="mdi mdi-account"></i> Profile
    </h4>
</div>

                {{-- ==================== PROFILE INFO SECTION ==================== --}}
                <div class="section-card p-4 mb-4">
                    @include('profile.partials.update-profile-information-form')
                </div>

                {{-- ==================== UPDATE PASSWORD SECTION ==================== --}}
                <div class="section-card p-4 mb-4">
                    @include('profile.partials.update-password-form')
                </div>

                {{-- ==================== DELETE ACCOUNT SECTION ==================== --}}
                <div class="section-card p-4">
                    @include('profile.partials.delete-user-form')
                </div>

            </div>
        </div>
    </div>
</div>

@endsection
