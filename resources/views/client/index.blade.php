@extends('layouts')

@section('content')

@include('partials.header')

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Clients</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">Add New Client</button>
    </div>

    @include('partials.session_message')

    <!-- Clients Table -->
    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Client Name</th>
                <th>Locations</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($clients as $client)
            <tr>
                <td>{{ $client->id }}</td>
                <td>{{ $client->name }}</td>
                <td>
                    @foreach($client->locations as $location)
                        <span class="badge bg-info">{{ $location->name }}</span>
                    @endforeach
                </td>
                <td>
                    <!-- View Button -->
                    <button class="btn btn-info btn-sm view-button"
                            data-id="{{ $client->id }}"
                            data-name="{{ $client->name }}"
                            data-created="{{ $client->created_at }}"
                            data-updated="{{ $client->updated_at }}"
                            data-locations='@json($client->locations->pluck("name"))'
                            data-bs-toggle="modal"
                            data-bs-target="#viewModal">
                        <i class="fas fa-eye"></i> View
                    </button>

                    <!-- Edit Button -->
                    <button class="btn btn-warning btn-sm" 
                            onclick="editClient({{ $client->id }}, '{{ $client->name }}', {{ json_encode($client->locations->pluck('id')) }})">
                        <i class="fas fa-edit"></i> Edit
                    </button>

                    <!-- Delete Button -->
                    <a href="{{ route('clients.destroy', $client->id) }}" 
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
        <form action="{{ route('clients.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createModalLabel">Add New Client</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body">
                @include('partials.validation_errors')
                    <div class="mb-3">
                        <label for="clientName" class="form-label">Client Name</label>
                        <input type="text" id="clientName" name="name" class="form-control" placeholder="Enter Client Name" value="{{ old('name') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="locationSelect" class="form-label">Select Locations</label>
                        <select id="locationSelect" name="locations[]" class="form-select selectWithCheckbox" multiple required>
                            @foreach($locations as $location)
                            <option value="{{ $location->id }}">{{ $location->name }}</option>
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
            <!-- Add Hidden ID Field -->
            <input type="hidden" id="editClientId" name="id">

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Edit Client</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                @include('partials.validation_errors')
                    <div class="mb-3">
                        <label for="editClientName" class="form-label">Client Name</label>
                        <input type="text" id="editClientName" name="name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="editLocationSelect" class="form-label">Select Locations</label>
                        <select id="editLocationSelect" name="locations[]" class="form-select selectWithCheckbox" multiple required>
                            @foreach($locations as $location)
                            <option value="{{ $location->id }}">{{ $location->name }}</option>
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
                <h5 class="modal-title" id="viewModalLabel">Client Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <p><strong>ID:</strong> <span id="viewId"></span></p>
                <p><strong>Name:</strong> <span id="viewName"></span></p>
                <p><strong>Locations:</strong> <span id="viewLocations"></span></p>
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
            var locations = $(this).data("locations").join(', ');
            var created = $(this).data("created");
            var updated = $(this).data("updated");

            $('#viewId').text(id);
            $('#viewName').text(name);
            $('#viewLocations').text(locations);
            $('#viewCreated').text(created);
            $('#viewUpdated').text(updated);
        });
    });

    function editClient(id, name, locationIds) {
    $('#editClientId').val(id);  // Set the hidden ID field
    $('#editClientName').val(name);
    $('#editLocationSelect').val(locationIds).change();

    const editForm = document.getElementById('editForm');
    editForm.action = `{{ route('clients.update', '') }}/${id}`;  

    var editModal = new bootstrap.Modal(document.getElementById('editModal'));
    editModal.show();
}


</script>
@endpush
