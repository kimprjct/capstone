@php
    use App\Models\ClinicInfo;
    $clinic = ClinicInfo::where('user_id', auth()->id())->first();
@endphp

<!-- Refined Modern Sidebar -->
<style>
    /* Toggle Switch Styles */
    .toggle-label {
        position: relative;
    }
    .toggle-label span {
        position: absolute;
        left: 0;
        top: 0;
        box-shadow: 0 1px 3px rgba(0,0,0,0.3);
    }
    input:checked + .toggle-label {
        background-color: #4ADE80;
    }
    input:focus + .toggle-label {
        outline: 2px solid rgba(99, 102, 241, 0.4);
    }
</style>

<div class="w-64 h-screen bg-gradient-to-b from-[#1F2937] to-[#0F172A] text-gray-100 fixed top-0 left-0 shadow-xl flex flex-col">

    <!-- Logo and Clinic Name -->
    <div class="flex flex-col items-center justify-center px-4 py-6 border-b border-gray-700">
        <img src="{{ asset('storage/' . $clinic->profile_picture) }}" alt="Clinic Logo"
            class="rounded-full shadow-md object-cover mb-3" style="width: 72px; height: 72px;">
        <h1 class="text-lg font-semibold text-center leading-tight tracking-wide">
            {{ $clinic ? $clinic->clinic_name : 'Clinic Dashboard' }}
        </h1>
        
        <!-- Open/Closed Switch -->
        <div class="mt-3 flex items-center justify-center">
            <form id="clinicStatusForm" method="POST" action="{{ route('clinic.update.status') }}" class="flex items-center">
                @csrf
                <span class="mr-2 text-sm {{ $clinic->is_open ? 'text-green-400' : 'text-gray-400' }}">Closed</span>
                <div class="relative inline-block w-12 align-middle select-none">
                    <input 
                        type="checkbox" 
                        name="is_open" 
                        id="clinic-status" 
                        class="opacity-0 absolute w-0 h-0"
                        {{ $clinic->is_open ? 'checked' : '' }}
                        onchange="document.getElementById('clinicStatusForm').submit()"
                    >
                    <label for="clinic-status" class="toggle-label block overflow-hidden h-6 rounded-full bg-gray-700 cursor-pointer">
                        <span class="block h-6 w-6 rounded-full bg-white transform transition-transform duration-300 ease-in-out {{ $clinic->is_open ? 'translate-x-6' : 'translate-x-0' }}"></span>
                    </label>
                </div>
                <span class="ml-2 text-sm {{ $clinic->is_open ? 'text-green-400 font-medium' : 'text-gray-400' }}">Open</span>
            </form>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="mt-6 px-4 flex-1 overflow-y-auto">
        <ul class="space-y-2 font-medium text-sm">
            <li>
                <a href="{{ route('clinic.dashboard') }}"
                    class="block px-4 py-3 rounded-md hover:bg-gray-700 hover:text-white transition duration-200">
                    Dashboard
                </a>
            </li>
            
            <li>
    <a href="{{ route('clinic.home') }}"
       class="block px-4 py-3 rounded-md hover:bg-gray-700 hover:text-white transition duration-200">
        Homepage
    </a>
</li>
            <li>
                <a href="{{ route('clinic.fields.index') }}"
                    class="block px-4 py-3 rounded-md hover:bg-gray-700 hover:text-white transition duration-200">
                    Appointment Form
                </a>
            </li>
            <li>
                <a href="{{ route('clinic.appointments.index') }}"
                    class="block px-4 py-3 rounded-md hover:bg-gray-700 hover:text-white transition duration-200">
                    Appointments
                </a>
            </li>
            <li>
                <a href="#"
                    class="block px-4 py-3 rounded-md hover:bg-gray-700 hover:text-white transition duration-200">
                    Doctors
                </a>
            </li>
            <li>
                <a href="#"
                    class="block px-4 py-3 rounded-md hover:bg-gray-700 hover:text-white transition duration-200">
                    Patients
                </a>
            </li>
            <li>
                <a href="{{ route('clinic.gallery.index') }}"
                    class="block px-4 py-3 rounded-md hover:bg-gray-700 hover:text-white transition duration-200">
                    Gallery
                </a>
            </li>
            <li>
                <a href="{{ route('clinic.settings.index') }}"
                    class="block px-4 py-3 rounded-md hover:bg-gray-700 hover:text-white transition duration-200">
                    Settings
                </a>
            </li>
        </ul>
    </nav>

    <!-- Logout -->
    <div class="px-4 py-4 border-t border-gray-800">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="w-full text-left px-4 py-3 text-red-400 hover:text-white hover:bg-red-600 rounded-md transition duration-200">
                Logout
            </button>
        </form>
    </div>
</div>
