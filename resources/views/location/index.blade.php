@extends('layouts')

@section('content')

@include('partials.header')

@can('isSuperAdmin')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Locations</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">Add New Location</button>
    </div>

    @include('partials.session_message')

    <!-- Locations Table -->
    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Location Name</th>
                <th>Business Logics</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($locations as $location)
            <tr>
                <td>{{ $location->id }}</td>
                <td>{{ $location->name }}</td>
                <td>
                    @foreach($location->businessLogics as $logic)
                        <span class="badge bg-info">{{ $logic->name }}</span>
                    @endforeach
                </td>
                <td>
                    <!-- View Button -->
                    <button class="btn btn-info btn-sm view-button"
                            data-id="{{ $location->id }}"
                            data-name="{{ $location->name }}"
                            data-created="{{ $location->created_at }}"
                            data-updated="{{ $location->updated_at }}"
                            data-business-logics='@json($location->businessLogics->pluck("name"))'
                            data-bs-toggle="modal"
                            data-bs-target="#viewModal">
                        <i class="fas fa-eye"></i> View
                    </button>

                    <!-- Edit Button -->
                    <button class="btn btn-warning btn-sm" 
                            onclick="editLocation({{ $location->id }}, '{{ $location->name }}', {{ json_encode($location->businessLogics->pluck('id')) }})">
                        <i class="fas fa-edit"></i> Edit
                    </button>

                    <!-- Delete Button -->
                    <a href="{{ route('locations.destroy', $location->id) }}" 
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
@endcan

@canany(['isAdmin', 'isUser'])
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Locations</h2>
    </div>

    <select name="locations[]" id="locationSelect" class="form-select locationSelect" multiple>
        @foreach($locations as $location)
            <option value="{{ $location->id }}">{{ $location->name }}</option>
        @endforeach
    </select>
</div>
@endcanany

<!-- Create Modal -->
<div class="modal fade" id="createModal" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('locations.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createModalLabel">Add New Location</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body">
                @include('partials.validation_errors')
                    <div class="mb-3">
                        <label for="locationName" class="form-label">Location Name</label>
                        <input type="text" id="locationName" name="name" class="form-control" placeholder="Enter Location Name" value="{{ old('name') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="businessLogicSelect" class="form-label">Select Business Logics</label>
                        <select id="businessLogicSelect" name="business_logics[]" class="form-select selectWithCheckbox" multiple required>
                            @foreach($businessLogics as $logic)
                            <option value="{{ $logic->id }}">{{ $logic->name }}</option>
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
            <!-- Laravel requires method spoofing for PUT requests -->
            <input type="hidden" name="_method" value="PUT">

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Edit Location</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                @include('partials.validation_errors')
                    <div class="mb-3">
                        <label for="editLocationName" class="form-label">Location Name</label>
                        <input type="text" id="editLocationName" name="name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="editBusinessLogicSelect" class="form-label">Select Business Logics</label>
                        <select id="editBusinessLogicSelect" name="business_logics[]" class="form-select selectWithCheckbox" multiple required>
                            @foreach($businessLogics as $logic)
                                <option value="{{ $logic->id }}">{{ $logic->name }}</option>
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
                <h5 class="modal-title" id="viewModalLabel">Location Details</h5>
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
            var businessLogics = $(this).data("business-logics").join(', ');
            var created = $(this).data("created");
            var updated = $(this).data("updated");

            $('#viewId').text(id);
            $('#viewName').text(name);
            $('#viewBusinessLogics').text(businessLogics);
            $('#viewCreated').text(created);
            $('#viewUpdated').text(updated);
        });
    });

    function editLocation(id, name, businessLogics) {
        // Set values in the form
        $('#editLocationName').val(name);
        $('#editBusinessLogicSelect').val(businessLogics).change();

        // Set the action attribute dynamically
        const editForm = document.getElementById('editForm');
        editForm.action = `/locations/${id}`;

        // Display the Edit Modal
        var editModal = new bootstrap.Modal(document.getElementById('editModal'));
        editModal.show();
    }

</script>
<script>
    $(document).ready(function () {
        $('.locationSelect').change(function () {
            let ids = $(this).val();

            if (ids && ids.length > 0) {
                $.ajax({
                    url: '/location-dropdowns',
                    method: 'GET',
                    data: { ids: ids },
                    dataType: 'json',
                    success: function (data) {
                        updateSidebarMenus(data);
                    },
                    error: function (xhr) {
                        console.error("Error:", xhr.responseText);
                    }
                });
            } else {
                clearSidebar();
            }
        });

        function updateSidebarMenus(data) {
            const sidebar = $('#dynamic-menus');

            // Clear existing menus
            sidebar.empty();

            // Add Clients
            if (data.clients.length) {
                sidebar.append('<h5 class="text-secondary mt-3">Clients</h5>');
                data.clients.forEach(client => {
                    sidebar.append(`<a href="/clients/${client.id}" class="dynamic-menu">${client.name}</a>`);
                });
            }

            // Add Sites
            if (data.sites.length) {
                sidebar.append('<h5 class="text-secondary mt-3">Sites</h5>');
                data.sites.forEach(site => {
                    sidebar.append(`<a href="/sites/${site.id}" class="dynamic-menu">${site.name}</a>`);
                });
            }

            // Add Agencies
            if (data.agencies.length) {
                sidebar.append('<h5 class="text-secondary mt-3">Agencies</h5>');
                data.agencies.forEach(agency => {
                    sidebar.append(`<a href="/agencies/${agency.id}" class="dynamic-menu">${agency.name}</a>`);
                });
            }
        }

        function clearSidebar() {
            $('#dynamic-menus').empty();
        }
    });
</script>
@endpush
