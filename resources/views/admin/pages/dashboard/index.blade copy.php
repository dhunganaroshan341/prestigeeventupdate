@extends('layouts.master')

@section('title') @lang('translation.Dashboards') @endsection

@section('content')

@component('components.breadcrumb')
@slot('li_1') Dashboards @endslot
@slot('title') Dashboard @endslot
@endcomponent

<div class="row">

    {{-- ================= LEFT : WELCOME (1/4) ================= --}}
    <div class="col-xl-3">
        <div class="card overflow-hidden">
            <div class="bg-primary-subtle">
                <div class="row">
                    <div class="col-7">
                        <div class="text-primary p-3">
                            <h5 class="text-primary">Welcome Back!</h5>
                            <p>CMS Dashboard</p>
                        </div>
                    </div>
                    <div class="col-5 align-self-end">
                        <img src="{{ asset('build/images/profile-img.png') }}" class="img-fluid" alt="">
                    </div>
                </div>
            </div>

            <div class="card-body pt-0 text-center">
                <div class="avatar-md mb-3 mx-auto">
                    <img src="{{ asset('build/images/users/avatar-1.jpg') }}" class="img-thumbnail rounded-circle">
                </div>

                <h5 class="font-size-15">{{ Auth::user()->name ?? 'Admin' }}</h5>
                <p class="text-muted mb-3">Administrator</p>

                <a href="#" class="btn btn-primary btn-sm">
                    View Profile
                </a>
            </div>
        </div>
    </div>

    {{-- ================= RIGHT : MAIN CONTENT (3/4) ================= --}}
    <div class="col-xl-9">

        {{-- ===== STATS ===== --}}
        <div class="row">
            <div class="col-md-4">
                <div class="card mini-stats-wid">
                    <div class="card-body d-flex justify-content-between">
                        <div>
                            <p class="text-muted fw-medium">Pages</p>
                            <h4>24</h4>
                        </div>
                        <div class="avatar-sm rounded-circle bg-primary">
                            <span class="avatar-title">
                                <i class="bx bx-file font-size-24"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card mini-stats-wid">
                    <div class="card-body d-flex justify-content-between">
                        <div>
                            <p class="text-muted fw-medium">Blog Posts</p>
                            <h4>18</h4>
                        </div>
                        <div class="avatar-sm rounded-circle bg-primary">
                            <span class="avatar-title">
                                <i class="bx bx-news font-size-24"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card mini-stats-wid">
                    <div class="card-body d-flex justify-content-between">
                        <div>
                            <p class="text-muted fw-medium">Media Files</p>
                            <h4>132</h4>
                        </div>
                        <div class="avatar-sm rounded-circle bg-primary">
                            <span class="avatar-title">
                                <i class="bx bx-images font-size-24"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ===== QUICK ACTIONS + WEBSITE STATUS ===== --}}
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-3">Quick Actions</h4>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="#" class="btn btn-primary btn-sm">+ Add Page</a>
                            <a href="#" class="btn btn-primary btn-sm">+ New Blog</a>
                            <a href="#" class="btn btn-primary btn-sm">+ Upload Banner</a>
                            <a href="#" class="btn btn-primary btn-sm">+ Menu Item</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Website Status Table -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title mb-4">Website Status</h4>

                                <ul class="list-unstyled mb-0">
                                    <li class="mb-2">
                                        Homepage: <span class="badge bg-success">Live</span>
                                    </li>
                                    <li class="mb-2">
                                        About Us: <span class="badge bg-warning">Draft</span>
                                    </li>
                                    <li class="mb-2">
                                        Blog - Laravel Tips: <span class="badge bg-success">Published</span>
                                    </li>
                                    <li class="mb-2">
                                        Contact Page: <span class="badge bg-secondary">Pending</span>
                                    </li>
                                    <li class="mb-2">
                                        Menu: <span class="badge bg-success">Configured</span>
                                    </li>
                                    <li class="mb-2">
                                        SEO Settings: <span class="badge bg-warning">Pending</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>



            </div>

            {{-- ===== RECENT ACTIVITY + LATEST CONTENT ===== --}}
            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title mb-4">Recent Activity</h4>
                            <ul class="verti-timeline list-unstyled">
                                <li class="event-list">Page <strong>Home</strong> updated</li>
                                <li class="event-list">Blog <strong>Laravel Tips</strong> published</li>
                                <li class="event-list">Banner uploaded</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title mb-4">Latest Content</h4>
                            <table class="table table-hover mb-0">
                                <tr>
                                    <td>Home</td>
                                    <td>Page</td>
                                    <td><span class="badge bg-success">Published</span></td>
                                    <td><a href="#" class="btn btn-sm btn-primary">Edit</a></td>
                                </tr>
                                <tr>
                                    <td>About Us</td>
                                    <td>Page</td>
                                    <td><span class="badge bg-warning">Draft</span></td>
                                    <td><a href="#" class="btn btn-sm btn-primary">Edit</a></td>
                                </tr>
                                <tr>
                                    <td>Laravel CMS</td>
                                    <td>Blog</td>
                                    <td><span class="badge bg-success">Published</span></td>
                                    <td><a href="#" class="btn btn-sm btn-primary">Edit</a></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    @endsection

    @section('script')
    <script src="{{ URL::asset('build/libs/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ URL::asset('build/js/pages/dashboard.init.js') }}"></script>
    @endsection