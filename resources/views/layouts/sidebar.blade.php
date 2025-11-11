<nav class="sidebar sidebar-offcanvas dynamic-active-class-disabled" id="sidebar">
  <ul class="nav">
    <li class="nav-item nav-profile not-navigation-link">
      <div class="nav-link">
        <div class="user-wrapper">
          <div class="profile-image">
            <img src="{{ url('assets/images/faces/face8.jpg') }}" alt="profile image">
          </div>
          <div class="text-wrapper">
            <p class="profile-name">Ankit Kashyap</p>
            <div class="dropdown" data-display="static">
              <a href="#" class="nav-link d-flex user-switch-dropdown-toggler" id="UsersettingsDropdown" href="#" data-toggle="dropdown" aria-expanded="false">
                <small class="designation text-muted">Developer</small>
                <span class="status-indicator online"></span>
              </a>
              <div class="dropdown-menu" aria-labelledby="UsersettingsDropdown">
                <a class="dropdown-item p-0">
                  <div class="d-flex border-bottom">
                    <div class="py-3 px-4 d-flex align-items-center justify-content-center">
                      <i class="mdi mdi-bookmark-plus-outline mr-0 text-gray"></i>
                    </div>
                    <div class="py-3 px-4 d-flex align-items-center justify-content-center border-left border-right">
                      <i class="mdi mdi-account-outline mr-0 text-gray"></i>
                    </div>
                    <div class="py-3 px-4 d-flex align-items-center justify-content-center">
                      <i class="mdi mdi-alarm-check mr-0 text-gray"></i>
                    </div>
                  </div>
                </a>
                <a class="dropdown-item mt-2"> Manage Accounts </a>
                <a class="dropdown-item"> Change Password </a>
                <a class="dropdown-item"> Check Inbox </a>
                <a class="dropdown-item"> Sign Out </a>
              </div>
            </div>
          </div>
        </div>
        <button class="btn btn-success btn-block">New College <i class="mdi mdi-plus"></i>
        </button>
      </div>
    </li>
    <li class="nav-item {{ active_class(['/']) }}">
      <a class="nav-link" href="{{ url('/') }}">
        <i class="menu-icon mdi mdi-television"></i>
        <span class="menu-title">Dashboard</span>
      </a>
    </li>
    <li class="nav-item {{ active_class(['basic-ui/*']) }}">
      <a class="nav-link" data-toggle="collapse" href="#basic-ui" aria-expanded="{{ is_active_route(['basic-ui/*']) }}" aria-controls="basic-ui">
        <i class="mdi mdi-settings"></i> &nbsp; 
        <span class="menu-title">Global Setting</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse {{ show_class(['academic-year/*']) }}" id="basic-ui">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item {{ active_class(['academic-year/index']) }}">
            <a class="nav-link" href="{{ url('/academic-year/index') }}">Academic Year</a>
          </li>
          <li class="nav-item {{ active_class(['basic-ui/dropdowns']) }}">
            <a class="nav-link" href="#">Form Setting</a>
          </li>
          <li class="nav-item {{ active_class(['basic-ui/typography']) }}">
            <a class="nav-link" href="#">Dynamic Report</a>
          </li>
        </ul>
      </div>
    </li>

    <li class="nav-item {{ active_class(['course/*']) }}">
      <a class="nav-link" data-toggle="collapse" href="#course" aria-expanded="{{ is_active_route(['course/*']) }}" aria-controls="course">
        <i class="mdi mdi-book-open-page-variant"></i>&nbsp;
         <span class="menu-title">Course</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse {{ show_class(['course/course-type/*']) }}" id="course">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item {{ active_class(['course/course-type/index']) }}">
            <a class="nav-link" href="{{ url('/course/course-type/index') }}">Course Type</a>
          </li>

          <li class="nav-item {{ active_class(['course/index']) }}">
            <a class="nav-link" href="{{ url('/course/index') }}">Course </a>
          </li>
        </ul>
      </div>
    </li>
    <li class="nav-item {{ active_class(['college/*']) }}">
      <a class="nav-link" data-toggle="collapse" href="#college" aria-expanded="{{ is_active_route(['college/*']) }}" aria-controls="college">
        <i class="mdi mdi-hospital-building"></i>&nbsp;
         <span class="menu-title">Manage College</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse {{ show_class(['college/*']) }}" id="college">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item {{ active_class(['college/index']) }}">
            <a class="nav-link" href="{{ url('/college/index') }}">College </a>
          </li>

          <li class="nav-item {{ active_class(['college/reports']) }}">
            <a class="nav-link" href="{{ url('/college/reports') }}">Reports </a>
          </li>
        </ul>
      </div>
    </li>

    <li class="nav-item {{ active_class(['charts/chartjs']) }}" hidden>
      <a class="nav-link" href="{{ url('/charts/chartjs') }}">
        <i class="menu-icon mdi mdi-chart-line"></i>
        <span class="menu-title">Charts</span>
      </a>
    </li>
    <li class="nav-item {{ active_class(['tables/basic-table']) }}" hidden>
      <a class="nav-link" href="{{ url('/tables/basic-table') }}">
        <i class="menu-icon mdi mdi-table-large"></i>
        <span class="menu-title">Tables</span>
      </a>
    </li>
    <li class="nav-item {{ active_class(['basic-ui/modals']) }}" hidden>
      <a class="nav-link" href="{{ url('/basic-ui/modals') }}">
        <i class="menu-icon mdi mdi-table-large"></i>
        <span class="menu-title">Modals</span>
      </a>
    </li>
    <li class="nav-item {{ active_class(['basic-ui/typography']) }}" hidden>
      <a class="nav-link" href="{{ url('/basic-ui/typography') }}">
        <i class="menu-icon mdi mdi-emoticon"></i>
        <span class="menu-title">Typography</span>
      </a>
    </li>
    <li class="nav-item {{ active_class(['basic-ui/dropdowns']) }}" hidden>
      <a class="nav-link" href="{{ url('/basic-ui/dropdowns') }}">
        <i class="menu-icon mdi mdi-emoticon"></i>
        <span class="menu-title">Dropdown</span>
      </a>
    </li>
    <li class="nav-item {{ active_class(['basic-ui/buttons']) }}" hidden>
      <a class="nav-link" href="{{ url('/basic-ui/buttons') }}">
        <i class="menu-icon mdi mdi-emoticon"></i>
        <span class="menu-title">Buttons</span>
      </a>
    </li>
    <li class="nav-item {{ active_class(['icons/material']) }}" hidden>
      <a class="nav-link" href="{{ url('/icons/material') }}">
        <i class="menu-icon mdi mdi-emoticon"></i>
        <span class="menu-title">Icons</span>
      </a>
    </li>
    <li class="nav-item {{ active_class(['user-pages/*']) }}" hidden>
      <a class="nav-link" data-toggle="collapse" href="#user-pages" aria-expanded="{{ is_active_route(['user-pages/*']) }}" aria-controls="user-pages">
        <i class="menu-icon mdi mdi-lock-outline"></i>
        <span class="menu-title">User Pages</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse {{ show_class(['user-pages/*']) }}" id="user-pages">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item {{ active_class(['user-pages/login']) }}">
            <a class="nav-link" href="{{ url('/user-pages/login') }}">Login</a>
          </li>
          <li class="nav-item {{ active_class(['user-pages/register']) }}">
            <a class="nav-link" href="{{ url('/user-pages/register') }}">Register</a>
          </li>
          <li class="nav-item {{ active_class(['user-pages/lock-screen']) }}">
            <a class="nav-link" href="{{ url('/user-pages/lock-screen') }}">Lock Screen</a>
          </li>
        </ul>
      </div>
    </li>
    <li class="nav-item">
    
    </li>
  </ul>
</nav>