@extends('layouts.app')

@section('sidebar')
<ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
    <!-- Dashboard -->
    <li class="nav-item">
        <a href="{{ route('student.dashboard') }}" class="nav-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>Dashboard</p>
        </a>
    </li>

    <!-- My Classes -->
    <li class="nav-item">
        <a href="{{ route('student.classes.index') }}" class="nav-link {{ request()->routeIs('student.classes.*') ? 'active' : '' }}">
            <i class="nav-icon fas fa-school"></i>
            <p>My Classes</p>
        </a>
    </li>

    <!-- Assignments -->
    <li class="nav-item">
        <a href="{{ route('student.assignments.index') }}" class="nav-link {{ request()->routeIs('student.assignments.*') || request()->routeIs('student.submissions.*') ? 'active' : '' }}">
            <i class="nav-icon fas fa-tasks"></i>
            <p>Assignments</p>
        </a>
    </li>

    <!-- Exams -->
    <li class="nav-item">
        <a href="{{ route('student.exams.index') }}" class="nav-link {{ request()->routeIs('student.exams.*') ? 'active' : '' }}">
            <i class="nav-icon fas fa-file-alt"></i>
            <p>Exams</p>
        </a>
    </li>

    <!-- Grades -->
    <li class="nav-item">
        <a href="{{ route('student.grades.index') }}" class="nav-link {{ request()->routeIs('student.grades.*') ? 'active' : '' }}">
            <i class="nav-icon fas fa-star"></i>
            <p>My Grades</p>
        </a>
    </li>
</ul>
@endsection
