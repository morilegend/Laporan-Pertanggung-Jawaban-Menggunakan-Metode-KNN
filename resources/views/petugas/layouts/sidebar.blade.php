<ul class="navbar-nav bg-gradient-dark sidebar sidebar-dark accordion" id="accordionSidebar">
    
    <li class="sidebar-brand d-flex flex-column align-items-center justify-content-center my-3">

        
    <li class="nav-item {{ Request::is('petugas') ? 'active' : '' }}">
        <a class="nav-link" href="{{ url('/petugas') }}">
            <i class="fas fa-fw fa-home"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <li class="nav-item {{ Request::is('petugas/dokumen*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ url('/petugas/dokumen') }}">
            <i class="fas fa-fw fa-file"></i>
            <span>Dokumen</span>
        </a>
    </li>

    <li class="nav-item {{ Request::is('petugas/file_penunjang*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ url('/petugas/file_penunjang') }}">
            <i class="fas fa-fw fa-envelope"></i>
            <span>File Penunjang</span>
        </a>
    </li>

    <li class="nav-item {{ Request::is('petugas/prediksi*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ url('/petugas/prediksi') }}">
            <i class="fas fa-fw fa-percent"></i>
            <span>Prediksi</span>
        </a>
    </li>

</ul>