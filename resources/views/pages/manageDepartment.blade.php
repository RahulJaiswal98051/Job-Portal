@extends('dashboard.includes.layout')
@section('content')

<div class="breadcrumbs overlay">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="breadcrumbs-content">
                    <h1 class="page-title">Manage Departments</h1>
                    <p>List of all registered organization departments.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="manage-jobs section">
    <div class="container">
        <div class="alerts-inner">
            <div class="row">
                <div class="col-12">

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">S.N</th>
                                    <th scope="col">Department</th>
                                    <th scope="col">Department Id</th>
                                    <th scope="col">Description</th>
                                    <th scope="col">Logo</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($departments as $department)
                                <tr>
                                    <td>{{ ($departments->currentPage() - 1) * $departments->perPage() + $loop->iteration }}</td>
                                    <td>{{ $department->department_name }}</td>
                                    <td>{{ $department->department_id }}</td>
                                    <td>{{ Str::limit($department->description, 100) }}</td>
                                    <td>
                                        @if($department->logo)
                                            <img src="{{ asset('storage/department_logo/' . $department->logo) }}" width="50" class="img-fluid">
                                        @else
                                            <span>No Logo</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('departments.edit', $department->department_id) }}" class="btn btn-sm btn-primary">Edit</a>
                                        <form action="{{ route('departments.destroy', $department->department_id) }}" method="POST" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-danger" onclick="return confirm('Are You sure to Delete this?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center">No departments found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="pagination mt-3">
                        {{ $departments->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection
