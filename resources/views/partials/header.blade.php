<!-- Header -->
<div class="container-fluid bg-light shadow-sm py-3 mb-4">
    <div class="d-flex justify-content-between align-items-center">

        <!-- Location Selector (Only for Admin & User) -->
        @cannot('isSuperAdmin')
        <div class="d-flex align-items-center">
            <h2 class="mb-0 me-3 text-primary">
                <i class="fas fa-map-marker-alt"></i> Locations
            </h2>

            <select name="locations[]" id="headerLocationSelect" 
                class="form-select locationSelect selectWithCheckbox rounded-pill shadow-sm"
                multiple style="width: 300px; max-width: 100%;">
                @foreach($locations as $location)
                    <option value="{{ $location->id }}">{{ $location->name }}</option>
                @endforeach
            </select>
        </div>
        @endcannot

        <!-- Spacer to Push Profile to the Right for Super Admin -->
        @can('isSuperAdmin')
        <div class="flex-grow-1"></div>
        @endcan

        <!-- User Profile + Logout -->
        <div class="d-flex align-items-center gap-4 ms-auto">
            
            <!-- User Profile Dropdown -->
            <div class="dropdown">
                <button class="btn btn-outline-secondary dropdown-toggle" type="button" 
                        id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-user-circle"></i> {{ Auth::user()->name }}
                </button>

                <ul class="dropdown-menu shadow" aria-labelledby="userDropdown">
                    <li>
                        <a class="dropdown-item" href="{{ route('users.index') }}">
                            <i class="fas fa-user"></i> Profile
                        </a>
                    </li>

                    <li>
                        <form action="{{ route('logout') }}" method="POST" class="d-inline w-100 m-0 p-0">
                            @csrf
                            <div class="d-flex align-items-center dropdown-item text-danger" style="cursor: pointer; padding: 0.5rem 1rem;">
                                <i class="fas fa-sign-out-alt me-2"></i>
                                <input type="submit" value="Logout" class="btn btn-link text-danger p-0 m-0" style="text-decoration: none; border: none; background: transparent; cursor: pointer; font-size: 1rem;">
                            </div>
                        </form>
                    </li>
                </ul>


            </div>
        </div>
    </div>
</div>
