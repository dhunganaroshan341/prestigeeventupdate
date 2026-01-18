@extends('frontend.layout.main')
@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="{{ route('leads.index') }}">
                <i class="bi bi-house"></i> Home
            </a>
        </li>
        <li class="breadcrumb-item active" aria-current="page">
            <i class="bi bi-people"></i> Leads
        </li>
    </ol>
</nav>
<!-- LEADS -->
@forelse ($leads as $lead)
<div class="card mb-4">
    <div class="card-body">

        <!-- Lead Info -->
        <div class="row mb-2 lead-meta">
            <div class="col-md-4">
                <i class="bi bi-person"></i>
                <strong>{{ $lead->name }}</strong>
            </div>
            <div class="col-md-4">
                <i class="bi bi-telephone"></i>
                {{ $lead->phone ?? '-' }}
            </div>
            <div class="col-md-4">
                <i class="bi bi-building"></i>
                {{ $lead->organization ?? '-' }}
            </div>
        </div>

        <!-- Children -->
        <div class="mt-3">
            <strong>
                <i class="bi bi-people"></i> Children
            </strong>

            @if ($lead->children->count())
            <div class="mt-2">
                @foreach ($lead->children as $child)
                <div class="child-box">
                    <div class="d-flex justify-content-between">
                        <div>
                            <strong>{{ $child->name }}</strong>
                            <span class="text-muted">
                                ({{ $child->qualification ?? 'N/A' }}
                                • {{ $child->location ?? 'N/A' }})
                            </span>
                        </div>

                        <span class="badge {{ $child->married ? 'badge-married' : 'badge-single' }} badge-sm">
                            {{ $child->married ? 'Married' : 'Single' }}
                        </span>


                    </div>

                    @if ($child->married && $child->spouse)
                    <div class="mt-1 text-muted">
                        <i class="bi bi-person-check"></i>
                        Spouse: {{ $child->spouse->spouse_name }}
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
            @else
            <span class="text-muted">
                <i class="bi bi-info-circle"></i> No children
            </span>
            @endif
        </div>

    </div>
</div>
@empty
<div class="alert alert-info">
    <i class="bi bi-info-circle-fill"></i> No leads found.
</div>
@endforelse

<!-- PAGINATION -->
@if ($leads->hasPages())
<div class="d-flex justify-content-center mt-4">
    {{ $leads->links('pagination::bootstrap-5') }}
</div>
@endif

</div>

@endsection