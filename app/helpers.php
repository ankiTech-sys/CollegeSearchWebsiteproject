<?php
use App\Repositories\Admin\CourseRepository;
// For add'active' class for activated route nav-item
function active_class($path, $active = 'active') {
  return call_user_func_array('Request::is', (array)$path) ? $active : '';
}

// For checking activated route
function is_active_route($path) {
  return call_user_func_array('Request::is', (array)$path) ? 'true' : 'false';
}

// For add 'show' class for activated route collapse
function show_class($path) {
  return call_user_func_array('Request::is', (array)$path) ? 'show' : '';
}


if (!function_exists('nowdate')) {
    function nowdate($date, $format)
    {
        if (!$format) {
            $format = "Y-m-d";
        }
        return \Carbon\Carbon::createFromDate($date)->format($format);
    }
}
if (!function_exists('coursetypelist')) {
    function coursetypelist($search = null)
    {
        $data = new CourseRepository();
        return $data->coursetypelist($search);
    }
}