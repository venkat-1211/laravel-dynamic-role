@extends('layouts')

@section('content')

@include('partials.header')

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Roles</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">Add New Role</button>
    </div>

    @include('partials.session_message')

    <!-- Roles Table -->
    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Role Name</th>
                <th>Business Logics</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($roles as $role)
            <tr>
                <td>{{ $role->id }}</td>
                <td>{{ $role->name }}</td>
                <td>
                    @foreach($role->businessLogics as $businessLogic)
                        <span class="badge bg-info">{{ $businessLogic->name }}</span>
                    @endforeach
                </td>
                <td>
                    <!-- View Button -->
                    <button class="btn btn-info btn-sm view-button"
                            data-id="{{ $role->id }}"
                            data-name="{{ $role->name }}"
                            data-created="{{ $role->created_at }}"
                            data-updated="{{ $role->updated_at }}"
                            data-business-logics='@json($role->businessLogics->pluck("name"))'
                            data-bs-toggle="modal"
                            data-bs-target="#viewModal">
                        <i class="fas fa-eye"></i> View
                    </button>

                    <!-- Edit Button -->
                    <button class="btn btn-warning btn-sm" 
                            onclick="editRole({{ $role->id }}, '{{ $role->name }}', {{ json_encode($role->businessLogics->pluck('id')) }})">
                        <i class="fas fa-edit"></i> Edit
                    </button>

                    <!-- Delete Button -->
                    <a href="{{ route('roles.destroy', $role->id) }}" 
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
        <form action="{{ route('roles.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createModalLabel">Add New Role</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body">
                @include('partials.validation_errors')
                    <div class="mb-3">
                        <label for="roleName" class="form-label">Role Name</label>
                        <input type="text" id="roleName" name="name" class="form-control" placeholder="Enter Role Name" value="{{ old('name') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="businessLogicSelect" class="form-label">Select Business Logics</label>
                        <select id="businessLogicSelect" name="business_logics[]" class="form-select businessLogicSelect selectWithCheckbox" multiple required>
                            @foreach($businessLogics as $businessLogic)
                            <option value="{{ $businessLogic->id }}">{{ $businessLogic->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="locationSelect" class="form-label">Select Locations</label>
                        <select id="locationSelect" name="" class="form-select locationSelect" multiple>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="clientSelect" class="form-label">Select Client</label>
                        <select id="clientSelect" name="" class="form-select clientSelect" multiple>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="siteSelect" class="form-label">Select Site</label>
                        <select id="siteSelect" name="" class="form-select siteSelect" multiple>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="agencySelect" class="form-label">Select Agency</label>
                        <select id="agencySelect" name="" class="form-select agencySelect" multiple>
                        </select>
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
        <form id="editForm" method="POST">
            @csrf
            <!-- Laravel requires method spoofing for PUT requests -->
            <input type="hidden" name="_method" value="PUT">

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Edit Role</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                @include('partials.validation_errors')
                    <div class="mb-3">
                        <label for="editRoleName" class="form-label">Role Name</label>
                        <input type="text" id="editRoleName" name="name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="editBusinessLogicSelect" class="form-label">Select Business Logics</label>
                        <select id="editBusinessLogicSelect" name="business_logics[]" class="form-select businessLogicSelect selectWithCheckbox" multiple required>
                            @foreach($businessLogics as $businessLogic)
                            <option value="{{ $businessLogic->id }}">{{ $businessLogic->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="locationSelect" class="form-label">Select Locations</label>
                        <select id="" name="" class="form-select locationSelect" multiple>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="clientSelect" class="form-label">Select Client</label>
                        <select id="" name="" class="form-select clientSelect" multiple>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="siteSelect" class="form-label">Select Site</label>
                        <select id="" name="" class="form-select siteSelect" multiple>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="agencySelect" class="form-label">Select Agency</label>
                        <select id="" name="" class="form-select agencySelect" multiple>
                        </select>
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
                <h5 class="modal-title" id="viewModalLabel">Role Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <p><strong>ID:</strong> <span id="viewId"></span></p>
                <p><strong>Name:</strong> <span id="viewName"></span></p>
                <p><strong>Business Logics:</strong> <span id="viewBusinessLogics"></span></p>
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
        $(".view-button").click(function(){
            var id = $(this).data("id");
            var name = $(this).data("name");
            var logics = $(this).data("business-logics").join(', ');
            var created = $(this).data("created");
            var updated = $(this).data("updated");

            $('#viewId').text(id);
            $('#viewName').text(name);
            $('#viewBusinessLogics').text(logics);
            $('#viewCreated').text(created);
            $('#viewUpdated').text(updated);
        });

        $('.businessLogicSelect').change(function () {
            let ids = $(this).val();
            if (ids.length > 0) {
                $.get('/business-dropdowns', { ids: ids }, function (data) {

                    // Load Locations
                    $('.locationSelect').empty().append('<option value="">Select Location</option>');
                    data.locations.forEach(item => {
                        $('.locationSelect').append(`<option value="${item.id}">${item.name}</option>`);
                    });

                    // Load Clients
                    $('.clientSelect').empty().append('<option value="">Select Client</option>');
                    data.clients.forEach(item => {
                        $('.clientSelect').append(`<option value="${item.id}">${item.name}</option>`);
                    });

                    // Load Sites
                    $('.siteSelect').empty().append('<option value="">Select Site</option>');
                    data.sites.forEach(item => {
                        $('.siteSelect').append(`<option value="${item.id}">${item.name}</option>`);
                    });

                    // Load Agencies
                    $('.agencySelect').empty().append('<option value="">Select Agency</option>');
                    data.agencies.forEach(item => {
                        $('.agencySelect').append(`<option value="${item.id}">${item.name}</option>`);
                    });
                });
            }
        });

        $('.locationSelect').change(function () {
            let ids = $(this).val();
            if (ids.length > 0) {
                $.get('/location-dropdowns', { ids: ids }, function (data) {
                    // Load Clients
                    $('.clientSelect').empty().append('<option value="">Select Client</option>');
                    data.clients.forEach(item => {
                        $('.clientSelect').append(`<option value="${item.id}">${item.name}</option>`);
                    });

                    // Load Sites
                    $('.siteSelect').empty().append('<option value="">Select Site</option>');
                    data.sites.forEach(item => {
                        $('.siteSelect').append(`<option value="${item.id}">${item.name}</option>`);
                    });

                    // Load Agencies
                    $('.agencySelect').empty().append('<option value="">Select Agency</option>');
                    data.agencies.forEach(item => {
                        $('.agencySelect').append(`<option value="${item.id}">${item.name}</option>`);
                    });
                });
            }
        });

        $('.clientSelect').change(function () {
            let ids = $(this).val();
            if (ids.length > 0) {
                $.get('/client-dropdowns', { ids: ids }, function (data) {
                    // Load Sites
                    $('.siteSelect').empty().append('<option value="">Select Site</option>');
                    data.sites.forEach(item => {
                        $('.siteSelect').append(`<option value="${item.id}">${item.name}</option>`);
                    });

                    // Load Agencies
                    $('.agencySelect').empty().append('<option value="">Select Agency</option>');
                    data.agencies.forEach(item => {
                        $('.agencySelect').append(`<option value="${item.id}">${item.name}</option>`);
                    });
                });
            }
        });

        $('.siteSelect').change(function () {
            let ids = $(this).val();
            if (ids.length > 0) {
                $.get('/site-dropdowns', { ids: ids }, function (data) {

                    // Load Agencies
                    $('.agencySelect').empty().append('<option value="">Select Agency</option>');
                    data.agencies.forEach(item => {
                        $('.agencySelect').append(`<option value="${item.id}">${item.name}</option>`);
                    });
                });
            }
        });

        $("#editModal").on("hidden.bs.modal", function () {
            window.location.reload();
        });
        $("#createModal").on("hidden.bs.modal", function () {
            window.location.reload();
        });

    });

    function editRole(id, name, logics) {
        $('#editRoleName').val(name);
        $('#editBusinessLogicSelect').val(logics).change();
        $('#editForm').attr('action', `/roles/${id}`);
        var editModal = new bootstrap.Modal(document.getElementById('editModal'));
        editModal.show();
    }
</script>
@endpush
