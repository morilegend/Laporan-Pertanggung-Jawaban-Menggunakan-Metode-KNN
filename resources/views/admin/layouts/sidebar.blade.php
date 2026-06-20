<ul class="navbar-nav bg-gradient-dark sidebar sidebar-dark accordion" id="accordionSidebar">
    
    <li class="sidebar-brand d-flex flex-column align-items-center justify-content-center my-3">
        

        <hr class="sidebar-divider my-0">
        
    <li class="nav-item {{ Request::is('admin') ? 'active' : '' }}">
        <a class="nav-link" href="{{ url('/admin') }}">
            <i class="fas fa-fw fa-home"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <hr class="sidebar-divider my-0">
    
    <li class="nav-item {{ Request::is('admin/users*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ url('/admin/users') }}">
            <i class="fas fa-fw fa-user"></i>
            <span>Users</span>
        </a>
    </li>

    <hr class="sidebar-divider my-0">
    
    <li class="nav-item {{ Request::is('admin/dokumen*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ url('/admin/dokumen') }}">
            <i class="fas fa-fw fa-file"></i>
            <span>Dokumen</span>
        </a>
    </li>

    <hr class="sidebar-divider my-0">
    
    <li class="nav-item {{ Request::is('admin/file_penunjang*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ url('/admin/file_penunjang') }}">
            <i class="fas fa-fw fa-envelope"></i>
            <span>File Penunjang</span>
        </a>
    </li>

    <hr class="sidebar-divider my-0">
    
    <li class="nav-item {{ Request::is('admin/prediksi*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ url('/admin/prediksi') }}">
            <i class="fas fa-fw fa-percent"></i>
            <span>Prediksi</span>
        </a>
    </li>
</ul>