<ul class="navbar-nav bg-gradient-dark sidebar sidebar-dark accordion" id="accordionSidebar">
    
    <li class="sidebar-brand d-flex flex-column align-items-center justify-content-center my-3">
        <hr class="sidebar-divider my-0">

    <li class="nav-item {{ Request::is('perangkat_daerah') ? 'active' : '' }}">
        <a class="nav-link" href="{{ url('/perangkat_daerah') }}">
            <i class="fas fa-fw fa-home"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <hr class="sidebar-divider my-0">
    <li class="nav-item {{ Request::is('perangkat_daerah/file_upload') || Request::is('perangkat_daerah/file_upload/*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ url('/perangkat_daerah/file_upload') }}">
            <i class="fas fa-fw fa-file"></i>
            <span>File Upload</span>
        </a>
    </li>

    <hr class="sidebar-divider my-0">
    <li class="nav-item {{ Request::is('perangkat_daerah/file_penunjang') || Request::is('perangkat_daerah/file_penunjang/*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ url('/perangkat_daerah/file_penunjang') }}">
            <i class="fas fa-fw fa-envelope"></i>
            <span>File Penunjang</span>
        </a>
    </li>
</ul>