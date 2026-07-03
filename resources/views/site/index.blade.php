@extends('layouts')

@section('content')

@include('partials.header')

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Sites</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">Add New Site</button>
    </div>

    @include('partials.session_message')

    <!-- Sites Table -->
    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Site Name</th>
                <th>Clients</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sites as $site)
            <tr>
                <td>{{ $site->id }}</td>
                <td>{{ $site->name }}</td>
                <td>
                    @foreach($site->clients as $client)
                        <span class="badge bg-info">{{ $client->name }}</span>
                    @endforeach
                </td>
                <td>
                    <!-- View Button -->
                    <button class="btn btn-info btn-sm view-button"
                            data-id="{{ $site->id }}"
                            data-name="{{ $site->name }}"
                            data-created="{{ $site->created_at }}"
                            data-updated="{{ $site->updated_at }}"
                            data-clients='@json($site->clients->pluck("name"))'
                            data-bs-toggle="modal"
                            data-bs-target="#viewModal">
                        <i class="fas fa-eye"></i> View
                    </button>

                    <!-- Edit Button -->
                    <button class="btn btn-warning btn-sm" 
                            onclick="editSite({{ $site->id }}, '{{ $site->name }}', {{ json_encode($site->clients->pluck('id')) }})">
                        <i class="fas fa-edit"></i> Edit
                    </button>

                    <!-- Delete Button -->
                    <a href="{{ route('sites.destroy', $site->id) }}" 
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
        <form action="{{ route('sites.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createModalLabel">Add New Site</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body">
                @include('partials.validation_errors')
                    <div class="mb-3">
                        <label for="siteName" class="form-label">Site Name</label>
                        <input type="text" id="siteName" name="name" class="form-control" placeholder="Enter Site Name" value="{{ old('name') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="clientSelect" class="form-label">Select Clients</label>
                        <select id="clientSelect" name="clients[]" class="form-select selectWithCheckbox" multiple required>
                            @foreach($clients as $client)
                            <option value="{{ $client->id }}">{{ $client->name }}</option>
                            @endforeach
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
            <input type="hidden" name="_method" value="PUT">

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Edit Site</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    @include('partials.validation_errors')
                    <div class="mb-3">
                        <label for="editSiteName" class="form-label">Site Name</label>
                        <input type="text" id="editSiteName" name="name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="editClientSelect" class="form-label">Select Clients</label>
                        <select id="editClientSelect" name="clients[]" class="form-select selectWithCheckbox" multiple required>
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}">{{ $client->name }}</option>
                            @endforeach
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
                <h5 class="modal-title" id="viewModalLabel">Site Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <p><strong>ID:</strong> <span id="viewId"></span></p>
                <p><strong>Name:</strong> <span id="viewName"></span></p>
                <p><strong>Clients:</strong> <span id="viewClients"></span></p>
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
            var clients = $(this).data("clients").join(', ');
            var created = $(this).data("created");
            var updated = $(this).data("updated");

            $('#viewId').text(id);
            $('#viewName').text(name);
            $('#viewClients').text(clients);
            $('#viewCreated').text(created);
            $('#viewUpdated').text(updated);
        });
    });

    function editSite(id, name, clients) {
        $('#editSiteName').val(name);
        $('#editClientSelect').val(clients).change();
        $('#editForm').attr('action', `/sites/${id}`);
        var editModal = new bootstrap.Modal(document.getElementById('editModal'));
        editModal.show();
    }
</script>
@endpush
