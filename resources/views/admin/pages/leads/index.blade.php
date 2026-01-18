@extends('layouts.master')

@section('title')
Leads
@endsection

@section('css')
<link href="{{ URL::asset('build/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet" />
<link href="{{ URL::asset('build/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}"
    rel="stylesheet" />
<style>
    ul.pagination li.page-item a.page-link {
        padding: 0.25rem 0.5rem;
        /* smaller buttons */
        font-size: 0.875rem;
        /* smaller font */
    }

    ul.pagination li.page-item span.page-link {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }

    .pagination svg {
        width: 1em;
        height: 1em;
    }
</style>
@endsection

@section('content')
@component('components.breadcrumb')
@slot('li_1')
CMS
@endslot
@slot('title')
Leads
@endslot
@endcomponent

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">

                {{-- ================= DESKTOP TABLE VIEW ================= --}}
                <div class="d-none d-md-block">
                    <div class="table-responsive">
                        <table class="table align-middle table-nowrap w-100">
                            <thead class="table-light">
                                <tr>
                                    <th>S.N</th>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Organization</th>
                                    <th>Children</th>
                                    <!-- <th>Action</th> -->
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($leads as $index => $lead)
                                <tr>
                                    <!-- <td>{{ $leads->firstItem() + $index }}</td> -->
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $lead->name }}</td>
                                    <td>{{ $lead->phone }}</td>
                                    <td>{{ $lead->organization }}</td>
                                    <td>
                                        @if ($lead->children->count())
                                        <button class="btn btn-sm btn-info" data-bs-toggle="modal"
                                            data-bs-target="#childrenModal"
                                            onclick='showChildren(@json($lead->children))'>
                                            View Children ({{ $lead->children->count() }})
                                        </button>
                                        @else
                                        <span class="text-muted">No Children</span>
                                        @endif
                                    </td>
                                    <!-- <td>
                                        <form action="{{ route('admin.leads.destroy', ['id' => $lead->id]) }}"
                                            method="POST" onsubmit="return confirm('Are you sure?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td> -->


                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">
                                        No leads found
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- ================= MOBILE STACKED VIEW ================= --}}
                <div class="d-md-none">
                    @forelse ($leads as $index => $lead)
                    <div class="card mb-3 shadow-sm">
                        <div class="card-body">

                            <div class="mb-2">
                                <small class="text-muted">S.N</small>
                                <div class="fw-semibold">
                                    {{ $leads->firstItem() + $index }}
                                </div>
                            </div>

                            <div class="mb-2">
                                <small class="text-muted">Name</small>
                                <div>{{ $lead->name }}</div>
                            </div>

                            <div class="mb-2">
                                <small class="text-muted">Phone</small>
                                <div>{{ $lead->phone }}</div>
                            </div>

                            <div class="mb-2">
                                <small class="text-muted">Organization</small>
                                <div>{{ $lead->organization }}</div>
                            </div>

                            <div>
                                <small class="text-muted">Children</small><br>
                                @if ($lead->children->count())
                                <button class="btn btn-sm btn-info mt-1" data-bs-toggle="modal"
                                    data-bs-target="#childrenModal" onclick='showChildren(@json($lead->children))'>
                                    View Children ({{ $lead->children->count() }})
                                </button>
                                @else
                                <span class="text-muted">No Children</span>
                                @endif
                            </div>

                        </div>
                    </div>
                    @empty
                    <div class="text-center text-muted">
                        No leads found
                    </div>
                    @endforelse
                </div>

                {{-- ================= PAGINATION (DESKTOP + MOBILE) ================= --}}
                <div class="mt-3 d-flex justify-content-center">
                    {{ $leads->links('pagination::bootstrap-5') }}
                </div>



            </div>
        </div>
    </div>
</div>

<!-- MODAL -->
<div class="modal fade" id="childrenModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Children Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <ul id="childrenList" class="list-group"></ul>
            </div>
        </div>
    </div>
</div>
@endsection
@section('script')
<style>
    ul.pagination li.page-item a.page-link {
        padding: 0.25rem 0.5rem;
        /* smaller buttons */
        font-size: 0.875rem;
        /* smaller font */
    }

    ul.pagination li.page-item span.page-link {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }

    .pagination svg {
        width: 1em;
        height: 1em;
    }
</style>
<script>
    function showChildren(children) {
        const list = document.getElementById('childrenList');
        list.innerHTML = '';

        if (!children.length) {
            list.innerHTML = '<li class="list-group-item text-muted">No children found</li>';
            return;
        }

        children.forEach(child => {
            list.innerHTML += `
            <li class="list-group-item">
                <strong>Name:</strong> ${child.name ?? 'N/A'}<br>
                <strong>Qualification:</strong> ${child.qualification ?? '-'}<br>
                <strong>Location:</strong> ${child.location ?? '-'}<br>
                <strong>Married:</strong> ${child.married ? 'Yes' : 'No'}
            </li>`;
        });
    }
</script>
@endsection