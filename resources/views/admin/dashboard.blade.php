@extends('layouts.admin')

@section('title', 'Admin Dashboard - Future Digital IT')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4">📊 Admin Dashboard</h2>
    <p class="text-muted">Welcome to your admin panel. Manage your website content from here.</p>

    <div class="row g-4">
        <!-- Contact Messages -->
        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-body">
                    <h3 class="fw-bold text-primary">{{ \App\Models\Contact::count() }}</h3>
                    <p class="text-muted mb-2">Contact Messages</p>
                    <a href="{{ route('admin.contacts.index') }}" class="btn btn-sm btn-outline-primary">View</a>
                </div>
            </div>
        </div>    

<!-- Appointments -->
<div class="col-md-3">
    <div class="card shadow-sm border-0 text-center">
        <div class="card-body">
            <h3 class="fw-bold text-success">{{ \App\Models\Appointment::count() }}</h3>
            <p class="text-muted mb-2">Appointments</p>
            <a href="{{ route('admin.appointments.index') }}" class="btn btn-sm btn-outline-success">View</a>
        </div>
    </div>
</div>
        

        <!-- Blogs -->
        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-body">
                    <h3 class="fw-bold text-success">{{ \App\Models\Blog::count() }}</h3>
                    <p class="text-muted mb-2">Blogs</p>
                    <a href="{{ route('admin.blogs.index') }}" class="btn btn-sm btn-outline-success">Manage</a>
                </div>
            </div>
        </div>

        <!-- Services -->
        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-body">
                    <h3 class="fw-bold text-warning">0</h3>
                    <p class="text-muted mb-2">Services</p>
                    <a href="{{ route('admin.services.index') }}" class="btn btn-sm btn-outline-warning">Manage</a>
                </div>
            </div>
        </div>

        <!-- Settings -->
        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-body">
                    <h3 class="fw-bold text-danger"><i class="fas fa-cog"></i></h3>
                    <p class="text-muted mb-2">Settings</p>
                    <a href="{{ route('admin.settings') }}" class="btn btn-sm btn-outline-danger">Update</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
