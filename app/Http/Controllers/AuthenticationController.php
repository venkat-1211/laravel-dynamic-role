<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\Role;
use App\Models\User;
use App\Repositories\Interfaces\LocationRepositoryInterface;
use App\Repositories\Interfaces\RoleRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;

class AuthenticationController extends Controller
{
    protected $locationRepository;

    public function __construct(LocationRepositoryInterface $locationRepository, RoleRepositoryInterface $roleRepository)
    {
        $this->locationRepository = $locationRepository;
        $this->roleRepository = $roleRepository;
    }

    public function index(Request $request)
    {
        return view('auth.login_register');
    }

    public function login(Request $request)
    {
        // Validate form data
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        // Attempt login
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            return redirect()->intended('/');
        }

        // Redirect back if authentication fails
        return Redirect::back()->with('error', 'Invalid credentials');
    }

    // Handle the registration process
    public function register(Request $request)
    {
        // Validate the form data
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator)->withInput();
        }

        // Create new user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Log the user in
        Auth::login($user);

        return redirect()->route('dashboard');
    }

    public function dashboard()
    {
        $user = Auth::user();
        // $locations = $this->locationRepository->withBusinessLogic();
        $locations = $this->locationRepository->getLocationByUserId();

        // Load the relationships
        $user->load('roles.businessLogics.locations.clients.sites.agencys');

        return view('auth.dashboard', compact('user', 'locations'));
    }

    // Logout method
    public function logout(Request $request)
    {
        Auth::logout(); // Logout the user
        $request->session()->invalidate(); // Invalidate the session
        $request->session()->regenerateToken(); // Regenerate CSRF token for security

        return Redirect::to('/login'); // Redirect to login page or any other page you want
    }

    public function users()
    {
        // if (Auth::user()->roles->pluck('id')->first() == 1) {
        //     $users = User::where('id', Auth::user()->id)->first();
        //     $users->load('roles.businessLogics.locations.clients.sites.agencys');
        // } else {
        //     $users = User::where('id', Auth::user()->id)->first();
        //     // Load the relationships
        //     $users->load('roles.businessLogics.locations.clients.sites.agencys');
        // }
        $users = User::where('id', Auth::user()->id)->first();
        $users->load('roles.businessLogics.locations.clients.sites.agencys');
        $allUsers = User::all();
        // $roles = Role::all();
        $roles = $this->roleRepository->all();
        // $locations = Location::with('businessLogics')->get();
        $locations = $this->locationRepository->withBusinessLogic();

        return view('auth.users', compact('users', 'roles', 'locations', 'allUsers'));
    }

    public function assignRole(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'role_id' => 'required|exists:roles,id',
        ]);

        $user = User::find($request->user_id);

        // Detach previous roles and assign new role
        $user->roles()->sync([$request->role_id]);

        return response()->json(['success' => 'Role assigned successfully']);
    }
}
