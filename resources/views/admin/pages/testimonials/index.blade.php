@extends('layouts.master')

@section('title') Testimonials @endsection

@section('css')
<link href="{{ URL::asset('build/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet"
    type="text/css" />
<link href="{{ URL::asset('build/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}"
    rel="stylesheet" type="text/css" />
@endsection

@section('content')
@component('components.breadcrumb')
@slot('li_1') CMS @endslot
@slot('title') Testimonials @endslot
@endcomponent

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="row mb-2">
                    <!-- <div class="col-sm-4">
                        <input type="text" class="form-control" id="searchTableList" placeholder="Search...">
                    </div> -->
                    <div class="col-sm-8 text-sm-start">
                        <button class="btn btn-success btn-rounded add-item" data-bs-toggle="modal"
                            data-bs-target="#crudModal">
                            <i class="mdi mdi-plus me-1"></i> Add New Testimonial
                        </button>

                    </div>
                </div>

                <div class="table-responsive">
                    <table id="crud-table" class="table table-bordered dt-responsive nowrap w-100">

                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Designation</th>
                                <th>Message</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<!-- Generic CRUD Modal -->
@include('admin.pages.testimonials.create-modal')

@endsection

@section('script')

<script src="{{ URL::asset('build/libs/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ URL::asset('build/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ URL::asset('build/libs/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ URL::asset('build/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

@vite([
'resources/js/crud/generic-crud.js',
'resources/js/admin/testimonial/testimonial-generic-crud.js'
])

@endsection