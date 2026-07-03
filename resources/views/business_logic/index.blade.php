@extends('layouts')

@section('content')

@include('partials.header')

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Business Logic</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">Add Business Logic</button>
    </div>

    @include('partials.session_message')

    <!-- Business Logic Table -->
    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($businessLogics as $logic)
            <tr>
                <td>{{ $logic->id }}</td>
                <td>{{ $logic->name }}</td>
                <td>
                    <!-- View Button -->
                    <button class="btn btn-info btn-sm view-button"
                            data-id="{{ $logic->id }}"
                            data-name="{{ $logic->name }}"
                            data-created="{{ $logic->created_at }}"
                            data-updated="{{ $logic->updated_at }}"
                            data-bs-toggle="modal"
                            data-bs-target="#viewModal">
                        <i class="fas fa-eye"></i> View
                    </button>

                    <!-- Edit Button -->
                    <button class="btn btn-warning btn-sm edit-button"
                            data-id="{{ $logic->id }}"
                            data-name="{{ $logic->name }}"
                            data-bs-toggle="modal"
                            data-bs-target="#editModal">
                        <i class="fas fa-edit"></i> Edit
                    </button>

                    <!-- Delete Button -->
                    <a href="{{ route('business-logics.destroy', $logic->id) }}" 
                        class="btn btn-outline-danger btn-sm px-3 d-inline-flex align-items-center gap-1"
                        onclick="return confirm('Are you sure you want to delete this item?')">
                        <i class="fas fa-trash-alt"></i> Delete
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Create Modal -->
<div class="modal fade" id="createModal" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('business_logics.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createModalLabel">Add New Business Logic</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    @include('partials.validation_errors')
                    <div class="mb-3">
                        <label for="createBusinessLogicName" class="form-label">Business Logic Name</label>
                        <input type="text" id="createBusinessLogicName" name="name" class="form-control" placeholder="Enter Business Logic Name" value="{{ old('name') }}" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Save</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form id="editForm" method="POST" action="{{ route('business_logics.edit') }}">
            @csrf
            <input type="text" id="editBusinessLogicId" name="id" style="display:none">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Edit Business Logic</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    @include('partials.validation_errors')
                    <div class="mb-3">
                        <label for="editBusinessLogicName" class="form-label">Business Logic Name</label>
                        <input type="text" id="editBusinessLogicName" name="name" class="form-control" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Update</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- View Modal -->
<div class="modal fade" id="viewModal" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewModalLabel">Business Logic Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <p><strong>ID:</strong> <span id="viewId"></span></p>
                <p><strong>Name:</strong> <span id="viewName"></span></p>
                <p><strong>Created At:</strong> <span id="viewCreated"></span></p>
                <p><strong>Updated At:</strong> <span id="viewUpdated"></span></p>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    $(document).ready(function(){
        // Edit button logic
        $(".edit-button").click(function(){
            var id = $(this).data("id");
            var name = $(this).data("name");
            $('#editBusinessLogicId').val(id);
            $('#editBusinessLogicName').val(name);
        });

        // View button logic
        $(".view-button").click(function(){
            var id = $(this).data("id");
            var name = $(this).data("name");
            var created = $(this).data("created");
            var updated = $(this).data("updated");

            $('#viewId').text(id);
            $('#viewName').text(name);
            $('#viewCreated').text(created);
            $('#viewUpdated').text(updated);
        });
    });
</script>
@endpush
