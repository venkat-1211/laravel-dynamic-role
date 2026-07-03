@extends('layouts')

@section('content')

@include('partials.header')

<div class="container mt-4">
    @can('isSuperAdmin')
    <h2 class="text-center">Assign Roles to Users</h2>
    @endcannot
    @canany(['isAdmin', 'isUser'])
    <h2 class="text-center">Profile</h2>
    @endcanany

    <!-- Success Message -->
    <div id="successMessage" class="alert alert-success d-none"></div>

    <table class="table table-bordered table-striped mt-4">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Current Role</th>
                @can('isSuperAdmin')
                <th>Assign New Role</th>
                @endcannot
            </tr>
        </thead>
        @can('isSuperAdmin')
        <tbody>
            @foreach($allUsers as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>
                    @if($user->roles->isNotEmpty())
                        <span class="badge bg-success">{{ $user->roles->first()->name }}</span>
                    @else
                        <span class="badge bg-secondary">No Role</span>
                    @endif
                </td>
                <td>
                    <form class="assign-role-form">
                        @csrf
                        <input type="hidden" name="user_id" value="{{ $user->id }}">

                        <select name="role_id" class="form-select" required>
                            <option value="">Select Role</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}"
                                    {{ $user->roles->contains($role) ? 'selected' : '' }}>
                                    {{ $role->name }}
                                </option>
                            @endforeach
                        </select>

                        <button type="submit" class="btn btn-primary btn-sm mt-2">Assign</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
        @endcan
        @cannot('isSuperAdmin')
        <tbody>
            <tr>
                <td>{{ $users->id }}</td>
                <td>{{ $users->name }}</td>
                <td>{{ $users->email }}</td>
                <td>
                    @if($users->roles->isNotEmpty())
                        <span class="badge bg-success">{{ $users->roles->first()->name }}</span>
                    @else
                        <span class="badge bg-secondary">No Role</span>
                    @endif
                </td>
            </tr>
        </tbody>
        @endcannot
    </table>
</div>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-primary"><i class="fas fa-sitemap"></i> User Role Relationship Tree</h2>
    </div>

    <div class="card shadow-sm p-4">
        <ul class="list-group">
            @foreach($users->roles as $role)
                <li class="list-group-item bg-light border-0 shadow-sm mb-3">
                    <h5 class="text-secondary"><i class="fas fa-user-tag"></i> Role: {{ $role->name }}</h5>

                    <ul class="list-group mt-3">
                        @foreach($role->businessLogics as $businessLogic)
                            <li class="list-group-item border-start border-primary">
                                <strong>Business Logic:</strong> {{ $businessLogic->name }}

                                <ul class="list-group mt-2">
                                    @foreach($businessLogic->locations as $location)
                                        <li class="list-group-item border-start border-info">
                                            <strong>Location:</strong> {{ $location->name }}

                                            <ul class="list-group mt-2">
                                                @foreach($location->clients as $client)
                                                    <li class="list-group-item border-start border-success">
                                                        <strong>Client:</strong> {{ $client->name }}

                                                        <ul class="list-group mt-2">
                                                            @foreach($client->sites as $site)
                                                                <li class="list-group-item border-start border-warning">
                                                                    <strong>Site:</strong> {{ $site->name }}

                                                                    <ul class="list-group mt-2">
                                                                        @foreach($site->agencys as $agency)
                                                                            <li class="list-group-item border-start border-danger">
                                                                                <strong>Agency:</strong> {{ $agency->name }}
                                                                            </li>
                                                                        @endforeach
                                                                    </ul>
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </li>
                                    @endforeach
                                </ul>
                            </li>
                        @endforeach
                    </ul>
                </li>
            @endforeach
        </ul>
    </div>
</div>

@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $('.assign-role-form').submit(function (e) {
            e.preventDefault();

            let form = $(this);
            let formData = form.serialize();

            $.ajax({
                url: "{{ route('users.assignRole') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",   // Include CSRF token here
                    user_id: form.find('input[name="user_id"]').val(),
                    role_id: form.find('select[name="role_id"]').val()
                },
                success: function (response) {
                    $('#successMessage').text(response.success)
                        .removeClass('d-none')
                        .addClass('fade-in');

                    // Hide the message after 3 seconds
                    setTimeout(() => {
                        $('#successMessage').addClass('fade-out').removeClass('fade-in');
                    }, 3000);

                    // // Reload the page after 3.5 seconds
                    setTimeout(() => {
                        location.reload();
                    }, 1000);
                    // location.reload();
                },
                error: function (xhr) {
                    alert('Failed to assign role. Please try again.');
                }
            });
        });
    });
</script>

<style>
    .fade-in {
        animation: fadeIn 0.5s;
    }
    
    .fade-out {
        animation: fadeOut 0.5s;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }

    @keyframes fadeOut {
        from {
            opacity: 1;
        }
        to {
            opacity: 0;
        }
    }
</style>
@endpush
