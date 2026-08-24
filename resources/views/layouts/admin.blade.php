<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    
    <style>
        body { background-color: #fdfaf7; font-family: sans-serif; overflow-x: hidden; }
        
        .sidebar { min-height: 100vh; background-color: #664930; width: 250px; position: fixed; top: 0; left: 0; z-index: 1040; transition: all 0.3s ease; }
        .sidebar .brand { color: #FFDBBB; font-size: 1.1rem; font-weight: bold; padding: 20px; text-align: center; display: flex; align-items: center; justify-content: center; text-decoration: none; letter-spacing: 1px; border-bottom: 1px solid rgba(204, 190, 177, 0.1); }
        .sidebar .menu-title { color: #CCBEB1; font-size: 11px; padding: 15px 20px 5px; text-transform: uppercase; font-weight: bold; letter-spacing: 0.5px; }
        .sidebar .nav-link { color: #CCBEB1; padding: 12px 20px; transition: all 0.3s; font-weight: 500; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #FFDBBB; background-color: rgba(255, 219, 187, 0.1); }
        .sidebar .nav-link i { width: 22px; text-align: center; margin-right: 10px; }
        
        .main-content { margin-left: 250px; width: calc(100% - 250px); min-height: 100vh; display: flex; flex-direction: column; transition: all 0.3s ease; }
        
        .topbar { background-color: #ffffff; height: 70px; display: flex; align-items: center; justify-content: space-between; padding: 0 20px; box-shadow: 0 2px 10px rgba(102, 73, 48, 0.08); position: sticky; top: 0; z-index: 1020; }
        
        .content-page { padding: 25px; flex-grow: 1; }
        
        .footer { padding: 20px; color: #997E67; font-size: 0.9rem; display: flex; justify-content: space-between; border-top: 1px solid rgba(153, 126, 103, 0.15); background-color: #ffffff; }
        
        .sidebar-overlay { display: none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(102, 73, 48, 0.5); backdrop-filter: blur(2px); z-index: 1030; }

        @media (max-width: 991.98px) {
            .sidebar { left: -250px; }
            .sidebar.show { left: 0; }
            .main-content { margin-left: 0; width: 100%; }
            .sidebar-overlay.show { display: block; }
        }
    </style>
</head>
<body>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="d-flex">
        
        <div class="sidebar" id="sidebar">
            <a href="{{ route('admin.dashboard') }}" class="brand">
                <img src="{{ asset('logo.png') }}" alt="Logo" height="32" class="me-2">
                <span>WEB PELATIHAN</span>
            </a>
            
            <div class="menu-title">Menu</div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                        <i class="fa-solid fa-house"></i> Home
                    </a>
                </li>
                
                <div class="menu-title">Kelola Data</div>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('pelatihan.*') ? 'active' : '' }}" href="{{ route('pelatihan.index') }}">
                        <i class="fa-solid fa-folder-open"></i> Data Pelatihan
                    </a>
                </li>
                
                <li class="nav-item mt-4">
                    <a class="nav-link" href="{{ route('home') }}" target="_blank" style="color: #997E67;">
                        <i class="fa-solid fa-globe"></i> Lihat Website
                    </a>
                </li>
            </ul>
        </div>

        <div class="main-content">
            
            <div class="topbar">
                <div>
                    <button class="btn btn-link text-decoration-none p-0" id="sidebarToggle">
                        <i class="fa-solid fa-bars fs-4" style="color: #664930;"></i>
                    </button>
                </div>
                <div>
                    <div class="dropdown">
                        <button class="btn btn-light dropdown-toggle border-0 shadow-none d-flex align-items-center bg-transparent" type="button" data-bs-toggle="dropdown">
                            <img src="https://ui-avatars.com/api/?name=Admin&background=FFDBBB&color=664930&size=32" class="rounded-circle me-2 shadow-sm" alt="Avatar">
                            <span class="fw-bold" style="color: #664930;">Admin</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2 rounded-3">
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button class="dropdown-item text-danger fw-medium py-2" type="submit">
                                        <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="content-page">
                @yield('content')
            </div>

            <div class="footer">
                <div>{{ date('Y') }} &copy; Prodi Sistem Informasi.</div>
                <div>Universitas Pamulang</div>
            </div>
            
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    
    <script>
        $(document).ready(function() {
            $('.datatable').DataTable({
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json' 
                }
            });

            $('#sidebarToggle, #sidebarOverlay').on('click', function() {
                $('#sidebar').toggleClass('show');
                $('#sidebarOverlay').toggleClass('show');
            });
        });
    </script>
</body>
</html>