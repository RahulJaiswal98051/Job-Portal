@extends('layouts.admin')
@section('content')

<div class="breadcrumbs overlay">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="breadcrumbs-content">
                    <h1 class="page-title">Manage Organizations</h1>
                    <p>List of all registered business organizations.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Success Message -->
@if(session('success'))
<div class="container mt-3">
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
</div>
@endif

<div class="manage-jobs section">
    <div class="container">
        <div class="alerts-inner">
            <div class="row">
                <div class="col-lg-12 col-12">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">S.N</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Description</th>
                                    <th scope="col">Website</th>
                                    <th scope="col">Logo</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($organizations as $org)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $org->organization_name }}</td>
                                    <td>{{ Str::limit($org->description, 100) }}</td>
                                    <td>{{ $org->website }}</td>
                                    <td>
                                        @if($org->logo)
                                            <img src="{{ asset('storage/logo/' . $org->logo) }}" width="50" class="img-fluid">
                                        @else
                                            <span>No Logo</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('organizations.edit', $org->organization_id) }}" class="btn btn-sm btn-primary">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('organizations.destroy', $org->organization_id) }}" method="POST" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this?')">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center">No organizations found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="pagination mt-3">
                        {{ $organizations->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection
