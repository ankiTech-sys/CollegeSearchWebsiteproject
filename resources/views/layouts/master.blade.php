<!DOCTYPE html>
<html>
<head>
  <title>Star Admin Pro Laravel Dashboard Template</title>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
  <!-- CSRF Token -->
  <meta name="_token" content="{{ csrf_token() }}">
  
  <link rel="shortcut icon" href="{{ asset('/favicon.ico') }}">

 <link rel="stylesheet" href="{{ asset('assets/plugins/@mdi/font/css/materialdesignicons.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugins/perfect-scrollbar/perfect-scrollbar.css') }}">
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>



  @stack('plugin-styles')

<link rel="stylesheet" href="{{ asset('assets/plugins/plugin.css') }}">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/material_blue.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/alertify.min.css"/>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/themes/bootstrap.min.css"/>
<style>
    /* Skeleton Loader */
    .skeleton {
        display: inline-block;
        height: 20px;
        width: 100%;
        background: linear-gradient(-90deg, #e0e0e0 0%, #f5f5f5 50%, #e0e0e0 100%);
        background-size: 200% 100%;
        animation: shimmer 1.5s infinite;
        border-radius: 4px;
    }

/* DataTable pagination small buttons */
.dataTables_paginate .paginate_button {
    padding: 2px 8px !important;
    font-size: 15px !important;
    margin: 0 3px !important;
    border-radius: 4px !important;
}

.dataTables_paginate .paginate_button.current {
    background: #0d6efd !important; /* bootstrap primary color */
    color: white !important;
    border: 1px solid #0d6efd !important;
}

.dataTables_paginate .paginate_button:hover {
    background: #0d6efd !important;
    color: #fff !important;
}


    @keyframes shimmer {
        0% { background-position: 200% 0; }
        100% { background-position: -200% 0; }
    }
</style>
<!-- CSS: Neon rounded-pill styles -->
<style>
  :root{
    --shadow-strength: 0.6;
  }
.real-row {
    display: none;
}
  /* Base neon pill button */
  .neon-pill {
    border: none;
    border-radius: 9999px !important; /* full pill */
    padding: .6rem 1rem;
    font-weight: 600;
    letter-spacing: .2px;
    display: inline-flex;
    align-items: center;
    gap: .5rem;
    transition: transform .15s ease, box-shadow .2s ease, filter .2s ease, opacity .2s ease;
    color: #fff;
    position: relative;
    isolation: isolate;
  }
  .neon-pill:focus,
  .neon-pill:hover{
    transform: translateY(-1px);
    filter: brightness(1.1);
  }
  .neon-pill:active{
    transform: translateY(0);
    filter: brightness(0.98);
  }

  /* Soft glossy overlay */
  .neon-pill::after{
    content:"";
    position:absolute;
    inset:0;
    border-radius: inherit;
    background: linear-gradient(180deg, rgba(255,255,255,.18), rgba(255,255,255,0) 40%);
    mix-blend-mode: soft-light;
    pointer-events: none;
    z-index: -1;
  }

  /* Badge-style caret */
  .neon-caret{
    display:inline-block;
    width:.55rem; height:.55rem;
    border-right:2px solid currentColor;
    border-bottom:2px solid currentColor;
    rotate:45deg;
    transition: transform .2s ease;
  }
  .dropdown-toggle[aria-expanded="true"] .neon-caret{
    transform: rotate(225deg);
  }

 /* 1. Electric Blue → Purple (Clean version) */
.np-1{
    background: linear-gradient(135deg, #00C6FF, #6A00F4);
    border-radius: 9999px;
    color: #fff;
    transition: all .25s ease;

    /* Soft, clean, subtle shadow */
    box-shadow:
      0 3px 8px rgba(0, 198, 255, 0.22),
      0 0 10px rgba(106, 0, 244, 0.20);
}

.np-1:hover{
    /* Slightly brighter + a bit more defined glow */
    box-shadow:
      0 5px 12px rgba(0, 198, 255, 0.28),
      0 0 16px rgba(106, 0, 244, 0.30);
    filter: brightness(1.06);
}

  /* 2. Neon Pink → Deep Violet */
  .np-2{
    background: linear-gradient(135deg, #FF3CAC, #784BA0);
    box-shadow:
      0 6px 18px rgba(255, 60, 172, var(--shadow-strength)),
      0 0 24px rgba(120, 75, 160, .35);
  }
  .np-2:hover{ box-shadow:
      0 10px 26px rgba(255, 60, 172, calc(var(--shadow-strength)+.2)),
      0 0 34px rgba(120, 75, 160, .55);
  }

  /* 3. Lime Neon → Emerald */
  .np-3{
    background: linear-gradient(135deg, #A8FF3E, #00C853);
    color: #0b1a0f;
    text-shadow: 0 1px 0 rgba(255,255,255,.25);
    box-shadow:
      0 6px 18px rgba(168, 255, 62, var(--shadow-strength)),
      0 0 24px rgba(0,200,83,.35);
  }
  .np-3:hover{ box-shadow:
      0 10px 26px rgba(168, 255, 62, calc(var(--shadow-strength)+.2)),
      0 0 34px rgba(0,200,83,.55);
  }

  /* 4. Teal → Cyan Ice */
  .np-4{
    background: linear-gradient(135deg, #00E5FF, #00B8D4);
    box-shadow:
      0 6px 18px rgba(0, 229, 255, var(--shadow-strength)),
      0 0 24px rgba(0,184,212,.35);
  }
  .np-4:hover{ box-shadow:
      0 10px 26px rgba(0, 229, 255, calc(var(--shadow-strength)+.2)),
      0 0 34px rgba(0,184,212,.55);
  }

  /* 5. Sunset Orange → Amber */
  .np-5{
    background: linear-gradient(135deg, #FF6A00, #FFC300);
    color: #2b1600;
    text-shadow: 0 1px 0 rgba(255,255,255,.25);
    box-shadow:
      0 6px 18px rgba(255,106,0,var(--shadow-strength)),
      0 0 24px rgba(255,195,0,.35);
  }
  .np-5:hover{ box-shadow:
      0 10px 26px rgba(255,106,0, calc(var(--shadow-strength)+.2)),
      0 0 34px rgba(255,195,0,.55);
  }

  /* 6. Ultra Violet → Indigo */
  .np-6{
    background: linear-gradient(135deg, #7F00FF, #3F2B96);
    box-shadow:
      0 6px 18px rgba(127,0,255,var(--shadow-strength)),
      0 0 24px rgba(63,43,150,.35);
  }
  .np-6:hover{ box-shadow:
      0 10px 26px rgba(127,0,255, calc(var(--shadow-strength)+.2)),
      0 0 34px rgba(63,43,150,.55);
  }

  /* 7. Cyber Yellow → Hot Pink */
  .np-7{
    background: linear-gradient(135deg, #FFD200, #FF0066);
    color: #2a1600;
    text-shadow: 0 1px 0 rgba(255,255,255,.25);
    box-shadow:
      0 6px 18px rgba(255,210,0,var(--shadow-strength)),
      0 0 24px rgba(255,0,102,.35);
  }
  .np-7:hover{ box-shadow:
      0 10px 26px rgba(255,210,0, calc(var(--shadow-strength)+.2)),
      0 0 34px rgba(255,0,102,.55);
  }
/* 8. Clean Dark → Soft Indigo */
.np-8{
    background: linear-gradient(135deg, #0f0f0f, #2d2250);
    color: #ffffff;
    border-radius: 9999px;
    padding: .6rem 1rem;
    border: 1px solid rgba(255,255,255,0.08);

    /* Soft, clean shadow for white background */
    box-shadow:
      0 3px 8px rgba(0,0,0,0.12),
      0 0 10px rgba(60, 40, 120, 0.25);

    text-shadow: none;
    transition: all .2s ease;
}

.np-8:hover{
    text-decoration: none;
    color: #ffffff;

    /* Slightly brighter and sharper */
    box-shadow:
      0 5px 12px rgba(0,0,0,0.16),
      0 0 14px rgba(100, 70, 180, 0.35);

    filter: brightness(1.05);
}
.a{
  text-decoration: none;
  color: inherit;
}
.a:hover{
  text-decoration: none;
  color: white;
}


  /* ===== Soft Alert-like Background Utility Classes ===== */

/* PRIMARY */
.bg-primary-low {
    background-color: rgba(13, 110, 253, 0.12) !important;
    color: #084298 !important;
    border: 1px solid rgba(13, 110, 253, 0.3) !important;
    border-radius: .6rem;
}

/* SUCCESS */
.bg-success-low {
    background-color: rgba(25, 135, 84, 0.12) !important;
    color: #0f5132 !important;
    border: 1px solid rgba(25, 135, 84, 0.3) !important;
    border-radius: .6rem;
}

/* DANGER */
.bg-danger-low {
    background-color: rgba(220, 53, 69, 0.12) !important;
    color: #842029 !important;
    border: 1px solid rgba(220, 53, 69, 0.3) !important;
    border-radius: .6rem;
}

/* WARNING */
.bg-warning-low {
    background-color: rgba(255, 193, 7, 0.18) !important;
    color: #664d03 !important;
    border: 1px solid rgba(255, 193, 7, 0.33) !important;
    border-radius: .6rem;
}

/* INFO */
.bg-info-low {
    background-color: rgba(13, 202, 240, 0.16) !important;
    color: #055160 !important;
    border: 1px solid rgba(13, 202, 240, 0.33) !important;
    border-radius: .6rem;
}

/* DARK */
.bg-dark-low {
    background-color: rgba(33, 37, 41, 0.14) !important;
    color: #1a1d20 !important;
    border: 1px solid rgba(33, 37, 41, 0.35) !important;
    border-radius: .6rem;
}

/* SECONDARY */
.bg-secondary-low {
    background-color: rgba(108, 117, 125, 0.16) !important;
    color: #383d41 !important;
    border: 1px solid rgba(108, 117, 125, 0.35) !important;
    border-radius: .6rem;
}
/* ===== Bootstrap 5 Modal Only CSS (Safe for custom themes) ===== */

/* Modal backdrop */
.modal-backdrop {
    position: fixed;
    top: 0;
    left: 0;
    z-index: 1050;
    width: 100vw;
    height: 100vh;
    background-color: #000;
}
.modal-backdrop.show {
    opacity: 0.5;
}

/* Modal base */
.modal {
    position: fixed;
    top: 0;
    left: 0;
    z-index: 1055;
    display: none;
    width: 100%;
    height: 100%;
    overflow: hidden;
    outline: 0;
}

/* Base modal dialog */
.modal-dialog {
    position: relative;
    width: auto;
    max-width: 500px; /* default small modal width */
    margin: 1.75rem auto; /* center horizontally */
    pointer-events: none;
}

/* Center vertically */
.modal-dialog-centered {
    display: flex;
    align-items: center;
    min-height: calc(100% - 3.5rem);
}

/* Modal content */
.modal-content {
    position: relative;
    display: flex;
    flex-direction: column;
    width: 100%;
    pointer-events: auto;
    background-color: #fff;
    background-clip: padding-box;
    border: 1px solid rgba(0,0,0,0.15);
    border-radius: 0.5rem;
    outline: 0;
}

/* Modal header */
.modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.5rem 0.5rem !important;
    border-bottom: 1px solid rgba(0,0,0,0.1);
}

/* Close button */
.btn-close {
    padding: 0.75rem;
    margin: -0.375rem -0.375rem -0.375rem auto;
    background: transparent center/1em auto no-repeat;
    border: 0;
    font-size: 1.25rem;
    opacity: 0.5;
}
.btn-close:hover {
    opacity: 0.75;
}

/* Modal body */
.modal-body {
    position: relative;
    flex: 1 1 auto;
    padding: 1rem;
}

/* Modal footer */
.modal-footer {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    padding: 0.75rem;
    border-top: 1px solid rgba(0,0,0,0.1);
}

/* Large modal */
.modal-lg {
    max-width: 800px !important; /* adjust width */
    margin: 1.75rem auto !important; /* center horizontally */
}
/* Show animation */
.modal.show .modal-dialog {
    transform: none;
}
/* Base modal width + centering */
.modal-dialog {
    max-width: 500px; /* default like Bootstrap */
    margin: 1.75rem auto;
}

/* Medium (already working for you)
*/
.modal-md {
    max-width: 600px;
    margin: 1.75rem auto;
}



/* ✅ Extra Large modal */
.modal-xl {
    max-width: 1140px; /* adjust width */
    margin: 1.75rem auto; /* center horizontally */
}

/* ✅ Center the modal vertically */
.modal-dialog-centered {
    display: flex;
    align-items: center;
    min-height: calc(100% - 3.5rem);
}

/* ✅ Modal should never become full screen unless mobile */
@media (max-width: 768px) {
    .modal-dialog {
        max-width: 95% !important;
        margin: 1rem auto;
    }
}


/* ===== Bootstrap 5 Gap Utilities (safe minimal version) ===== */

.g-0, .gx-0 { --bs-gutter-x: 0; }
.g-0, .gy-0 { --bs-gutter-y: 0; }

.g-1, .gx-1 { --bs-gutter-x: 0.25rem; }
.g-1, .gy-1 { --bs-gutter-y: 0.25rem; }

.g-2, .gx-2 { --bs-gutter-x: 0.5rem; }
.g-2, .gy-2 { --bs-gutter-y: 0.5rem; }

.g-3, .gx-3 { --bs-gutter-x: 1rem; }
.g-3, .gy-3 { --bs-gutter-y: 1rem; }

.g-4, .gx-4 { --bs-gutter-x: 1.5rem; }
.g-4, .gy-4 { --bs-gutter-y: 1.5rem; }

.g-5, .gx-5 { --bs-gutter-x: 3rem; }
.g-5, .gy-5 { --bs-gutter-y: 3rem; }
/* ===== Custom Modern Checkbox (Bootstrap 5 compatible) ===== */

.form-check-input {
    width: 1.1rem;
    height: 1.1rem;
    margin-top: 0.25rem;
    vertical-align: middle;
    background-color: #fff;
    border: 2px solid #6c757d; /* neutral grey */
    border-radius: 4px;
    cursor: pointer;
    transition: all 0.2s ease-in-out;
    appearance: none;
}

/* When checked */
.form-check-input:checked {
    background-color: #1C028F; /* your deep blue theme */
    border-color: #1C028F;
    box-shadow: 0 0 4px rgba(28, 2, 143, 0.5);
}

/* Focus effect */
.form-check-input:focus {
    outline: none;
    box-shadow: 0 0 0 3px rgba(28, 2, 143, 0.25);
}

/* Disabled */
.form-check-input:disabled {
    background-color: #e9ecef;
    border-color: #ced4da;
    cursor: not-allowed;
}

/* Tick mark */
.form-check-input:checked::after {
    content: "";
    position: absolute;
    top: 2px;
    left: 4px;
    width: 4px;
    height: 8px;
    border: solid #fff;
    border-width: 0 2px 2px 0;
    transform: rotate(45deg);
}
/* ===== Custom Form Label Styling (Bootstrap 5 compatible) ===== */

.form-label {
    font-weight: 600;               /* semi-bold (modern look) */
    font-size: 0.92rem;             /* clean readable size */
    color: #1b1b1dff;                 /* your theme deep blue */
    margin-bottom: 0.35rem;         /* tighter spacing */
    display: inline-block;
    letter-spacing: 0.3px;          /* slight clarity improvement */
}

/* Optional subtle hover effect (for interactive UI) */
.form-label:hover {
    color: #ED4E0A;                 /* your orange-red accent */
    transition: 0.2s ease-in-out;
}

/* For required fields */
.form-label sup {
    color: #ED4E0A;                 /* red/alert tone for * */
    font-size: 0.75rem;
}

.default-hover {
    transition: all 0.22s ease-in-out;
}

.default-hover:hover {
    transform: translateY(-1px);
    box-shadow: 0 0 6px rgba(237, 78, 10, 0.25),   /* soft orange glow */
                0 0 4px rgba(28, 2, 143, 0.20);   /* soft blue glow */
}

.form-select {
  display: block;
  width: 100%;
 padding: 0.25rem 2.25rem 0.25rem 0.65rem;
  /* Adjustments for appearance */
  -moz-padding-start: calc(0.75rem - 3px);
  font-size: 0.92rem;
  font-weight: 400;
  line-height: 1.5;
  color: #545b61ff; /* Text color */
  background-color: #fff; /* Background color */
  background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e"); /* Custom caret SVG */
  background-repeat: no-repeat;
  background-position: right 0.75rem center;
  background-size: 16px 12px;
  border: 1px solid #ced4da; /* Border color */
  border-radius: 0.05rem;
  transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
  -webkit-appearance: none;
  -moz-appearance: none;
  appearance: none; /* Removes default browser styling */
}

.form-select:focus {
  border-color: #9fbae4ff; /* Focus border color */
  outline: 0;
  box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25); /* Focus shadow */
}

/* Styles for when the select is disabled */
.form-select:disabled {
  background-color: #e9ecef;
}
</style>

<link rel="stylesheet" href="{{ asset('css/app.css') }}">

 @stack('style')
</head>
<body data-base-url="{{url('/')}}">

  <div class="container-scroller" id="app">
    @include('layouts.header')
    <div class="container-fluid page-body-wrapper">
      @include('layouts.sidebar')
      <div class="main-panel">
        <div class="content-wrapper">
          @yield('content')
        </div>
        @include('layouts.footer')
      </div>
    </div>
  </div>

<script src="{{ asset('js/app.js') }}"></script>
<script src="{{ asset('assets/plugins/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <!-- plugin js -->
  @stack('plugin-scripts')
  <!-- end plugin js -->

<script src="{{ asset('assets/js/off-canvas.js') }}"></script>
<script src="{{ asset('assets/js/hoverable-collapse.js') }}"></script>
<script src="{{ asset('assets/js/misc.js') }}"></script>
<script src="{{ asset('assets/js/settings.js') }}"></script>
<script src="{{ asset('assets/js/todolist.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/alertify.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>


<script>
    @if(session('success'))
        alertify.set('notifier','position', 'bottom-right');
        alertify.success("{{ session('success') }}");
    @endif

    @if(session('error'))
        alertify.set('notifier','position', 'bottom-right');
        alertify.error("{{ session('error') }}");
    @endif
</script>

<script>
    flatpickr(".datepicker", {
        dateFormat: "d-m-Y",
        allowInput: true,
        altInput: true,
        altFormat: "d-m-Y",
        disableMobile: false
    });
</script>
<script>
$(document).on('click', '.delete-confirm', function(e) {
    e.preventDefault();

    let url = $(this).attr('href');

    Swal.fire({
        title: "Are you sure?",
        text: "This action cannot be undone.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#e3342f",
        cancelButtonColor: "#6c757d",
        confirmButtonText: "Yes, delete it!",
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = url;
        }
    });
});
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        @if ($errors->any())
            @foreach ($errors->all() as $error)
                alertify.set('notifier','position', 'bottom-right');
                alertify.error("{{ $error }}").dismissOthers(); // show one by one
            @endforeach
        @endif
    });
</script>

  @stack('custom-scripts')
</body>
</html>