@extends('layouts')

@section('content')

@include('partials.header')

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Agencies</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">Add New Agency</button>
    </div>

    @include('partials.session_message')

    <!-- Agencies Table -->
    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Agency Name</th>
                <th>Sites</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($agencies as $agency)
            <tr>
                <td>{{ $agency->id }}</td>
                <td>{{ $agency->name }}</td>
                <td>
                    @foreach($agency->sites as $site)
                        <span class="badge bg-info">{{ $site->name }}</span>
                    @endforeach
                </td>
                <td>
                    <!-- View Button -->
                    <button class="btn btn-info btn-sm view-button"
                            data-id="{{ $agency->id }}"
                            data-name="{{ $agency->name }}"
                            data-created="{{ $agency->created_at }}"
                            data-updated="{{ $agency->updated_at }}"
                            data-sites='@json($agency->sites->pluck("name"))'
                            data-bs-toggle="modal"
                            data-bs-target="#viewModal">
                        <i class="fas fa-eye"></i> View
                    </button>

                    <!-- Edit Button -->
                    <button class="btn btn-warning btn-sm" 
                            onclick="editAgency({{ $agency->id }}, '{{ $agency->name }}', {{ json_encode($agency->sites->pluck('id')) }})">
                        <i class="fas fa-edit"></i> Edit
                    </button>

                    <!-- Delete Button -->
                    <a href="{{ route('agencies.destroy', $agency->id) }}" 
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
        <form action="{{ route('agencies.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createModalLabel">Add New Agency</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body">
                    @include('partials.validation_errors')
                    <div class="mb-3">
                        <label for="agencyName" class="form-label">Agency Name</label>
                        <input type="text" id="agencyName" name="name" class="form-control @error('name') is-invalid @enderror"
                               placeholder="Enter Agency Name" value="{{ old('name') }}" required>
                        <!-- @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror -->
                    </div>

                    <div class="mb-3">
                        <label for="siteSelect" class="form-label">Select Sites</label>
                        <select id="siteSelect" name="sites[]" class="form-select selectWithCheckbox @error('sites') is-invalid @enderror" multiple required>
                            @foreach($sites as $site)
                                <option value="{{ $site->id }}" {{ (collect(old('sites'))->contains($site->id)) ? 'selected' : '' }}>
                                    {{ $site->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('sites')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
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
            @method('PUT')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Edit Agency</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    @include('partials.validation_errors')
                    <div class="mb-3">
                        <label for="editAgencyName" class="form-label">Agency Name</label>
                        <input type="text" id="editAgencyName" name="name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="editSiteSelect" class="form-label">Select Sites</label>
                        <select id="editSiteSelect" name="sites[]" class="form-select selectWithCheckbox" multiple required>
                            @foreach($sites as $site)
                            <option value="{{ $site->id }}">{{ $site->name }}</option>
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
                <h5 class="modal-title" id="viewModalLabel">Agency Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <p><strong>ID:</strong> <span id="viewId"></span></p>
                <p><strong>Name:</strong> <span id="viewName"></span></p>
                <p><strong>Sites:</strong> <span id="viewSites"></span></p>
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
            var sites = $(this).data("sites").join(', ');
            var created = $(this).data("created");
            var updated = $(this).data("updated");

            $('#viewId').text(id);
            $('#viewName').text(name);
            $('#viewSites').text(sites);
            $('#viewCreated').text(created);
            $('#viewUpdated').text(updated);
        });
    });

    function editAgency(id, name, sites) {
        $('#editAgencyName').val(name);
        $('#editSiteSelect').val(sites).change();
        $('#editForm').attr('action', `/agencies/${id}`);
        var editModal = new bootstrap.Modal(document.getElementById('editModal'));
        editModal.show();
    }
</script>
@endpush
