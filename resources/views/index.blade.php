

@extends('layout')

@section('content')
    <!-- Begin page -->
    <div class="wrapper">

        
        <!-- Sidenav Menu Start -->
        <div class="sidenav-menu">

            <!-- Brand Logo -->
            <a href="index.html" class="logo">
                <span class="logo-light">
                    <span class="logo-lg"><img src="assets/images/logo.png" alt="logo"></span>
                    <span class="logo-sm text-center"><img src="assets/images/logo-sm.png" alt="small logo"></span>
                </span>

                <span class="logo-dark">
                    <span class="logo-lg"><img src="assets/images/logo-dark.png" alt="dark logo"></span>
                    <span class="logo-sm text-center"><img src="assets/images/logo-sm.png" alt="small logo"></span>
                </span>
            </a>

            <!-- Sidebar Hover Menu Toggle Button -->
            <button class="button-sm-hover">
                <i class="ti ti-circle align-middle"></i>
            </button>

            <!-- Full Sidebar Menu Close Button -->
            <button class="button-close-fullsidebar">
                <i class="ti ti-x align-middle"></i>
            </button>

            <div data-simplebar>

                <!--- Sidenav Menu -->
                <ul class="side-nav">

                    <li class="side-nav-item">
                        <a href="{{ route('home') }}" class="side-nav-link">
                            <span class="menu-icon"><i class="ti ti-dashboard"></i></span>
                            <span class="menu-text">Accueil</span>
                            <span class="badge bg-success rounded-pill">5</span>
                        </a>
                    </li>


                    <li class="side-nav-item">
                        <a href="{{ route('tasks.create') }}" class="side-nav-link">
                            <span class="menu-icon"><i class="ti ti-plus"></i></span>
                            <span class="menu-text">Ajouter une tache</span>
                            <span class="badge bg-success rounded-pill">5</span>
                        </a>
                    </li>

                   

                    <li class="side-nav-item">
                        <a href="{{ route('tasks.index') }}" class="side-nav-link">
                            <span class="menu-icon"><i class="ti ti-list"></i></span>
                            <span class="menu-text"> Listes des taches</span>
                        </a>
                    </li>

                </ul>
                <!-- End Sidenav Menu -->

    </div>
    </div>
    <!-- End Sidenav Menu -->
    </div>
    <!-- End Page -->
@endsection

