@extends('dashboard.includes.layout')
@section('content')

<div class="breadcrumbs overlay">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="breadcrumbs-content">
                    <h1 class="page-title">Manage Members</h1>
                    <p>List of all Members in your organization.</p>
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
                                    <th scope="col">Name</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Department</th>
                                    <th scope="col">Role</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($members as $member)
                                <tr>
                                    <td>{{ ($members->currentPage() - 1) * $members->perPage() + $loop->iteration }}</td>
                                    <td>
                                    <img src="{{ asset('storage/profile/'.$member->profile) }}" width="50" class="img-fluid">
                                     {{ $member->name }}
                                    </td>
                                    <td>
                                        {{ $member->email }}
                                    </td>
                                    <td>
                                        {{ optional($member->department)->department_name ?: 'N/A' }}
                                    </td>
                                    <td>
                                        {{ $member->role }}
                                    </td>
                                    <td>
                                        <a href="{{ route('members.edit', $member->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                        <form action="{{ route('members.destroy', $member->id) }}" method="POST" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-danger" onclick="return confirm('Are You sure to Delete this?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center">No members found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="pagination mt-3">
                        {{ $members->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection
