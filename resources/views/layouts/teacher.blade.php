@extends('layouts.app')

@section('sidebar')
<ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
    <!-- Dashboard -->
    <li class="nav-item">
        <a href="{{ route('teacher.dashboard') }}" class="nav-link {{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>Dashboard</p>
        </a>
    </li>

    <!-- My Classes -->
    <li class="nav-item">
        <a href="{{ route('teacher.classes.index') }}" class="nav-link {{ request()->routeIs('teacher.classes.*') ? 'active' : '' }}">
            <i class="nav-icon fas fa-school"></i>
            <p>My Classes</p>
        </a>
    </li>

    <!-- Assignments -->
    <li class="nav-item">
        <a href="{{ route('teacher.assignments.index') }}" class="nav-link {{ request()->routeIs('teacher.assignments.*') ? 'active' : '' }}">
            <i class="nav-icon fas fa-tasks"></i>
            <p>Assignments</p>
        </a>
    </li>

    <!-- Exams -->
    <li class="nav-item">
        <a href="{{ route('teacher.exams.index') }}" class="nav-link {{ request()->routeIs('teacher.exams.*') ? 'active' : '' }}">
            <i class="nav-icon fas fa-file-alt"></i>
            <p>Exams</p>
        </a>
    </li>

    <!-- Reports -->
    <li class="nav-item">
        <a href="{{ route('teacher.reports.index') }}" class="nav-link {{ request()->routeIs('teacher.reports.*') ? 'active' : '' }}">
            <i class="nav-icon fas fa-chart-bar"></i>
            <p>Reports</p>
        </a>
    </li>
</ul>
@endsection
