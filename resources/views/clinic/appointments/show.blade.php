@php
    use App\Models\ClinicInfo;
    $clinic = $clinic ?? ClinicInfo::where('user_id', auth()->id())->first();
@endphp

<x-app-layout>
    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex space-x-6">
            
            {{-- Sidebar --}}
            <div class="w-1/4">
                @include('clinic.components.sidebar')
            </div>
            
            <div class="flex-1">
                <div class="bg-white shadow-xl rounded-lg p-8">
                    <div class="flex justify-between items-center mb-6">
                        <h1 class="text-2xl font-bold text-gray-800">Appointment Details</h1>
                        <a href="{{ route('clinic.appointments.index') }}" 
                           class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition duration-150">
                            Back to List
                        </a>
                    </div>
                    
                    @if(session('success'))
                        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
                            <p>{{ session('success') }}</p>
                        </div>
                    @endif
                    
                    <div class="bg-gray-50 p-4 rounded-lg mb-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <h2 class="text-lg font-medium text-gray-800 mb-2">Appointment Information</h2>
                                <div class="space-y-2">
                                    <p class="flex justify-between">
                                        <span class="text-gray-600">ID:</span>
                                        <span class="font-medium">#{{ $appointment->id }}</span>
                                    </p>
                                    <p class="flex justify-between">
                                        <span class="text-gray-600">Date Created:</span>
                                        <span class="font-medium">{{ $appointment->created_at->format('F d, Y h:i A') }}</span>
                                    </p>
                                    <p class="flex justify-between">
                                        <span class="text-gray-600">Current Status:</span>
                                        <span class="font-medium inline-flex px-2 py-1 text-xs rounded-full
                                            {{ $appointment->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                            {{ $appointment->status === 'confirmed' ? 'bg-blue-100 text-blue-800' : '' }}
                                            {{ $appointment->status === 'completed' ? 'bg-green-100 text-green-800' : '' }}
                                            {{ $appointment->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}
                                        ">{{ ucfirst($appointment->status) }}</span>
                                    </p>
                                </div>
                            </div>
                            
                            <div>
                                <h2 class="text-lg font-medium text-gray-800 mb-2">Owner Information</h2>
                                <div class="space-y-2">
                                    <p class="flex justify-between">
                                        <span class="text-gray-600">Name:</span>
                                        <span class="font-medium">{{ $appointment->owner_name }}</span>
                                    </p>
                                    <p class="flex justify-between">
                                        <span class="text-gray-600">Phone:</span>
                                        <span class="font-medium">{{ $appointment->owner_phone }}</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Status Update Form -->
                    <div class="bg-gray-50 p-4 rounded-lg mb-6">
                        <h2 class="text-lg font-medium text-gray-800 mb-2">Update Status</h2>
                        <form action="{{ route('clinic.appointments.update-status', $appointment->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="flex items-center space-x-4">
                                <select name="status" class="rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                    <option value="pending" {{ $appointment->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="confirmed" {{ $appointment->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                    <option value="completed" {{ $appointment->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="cancelled" {{ $appointment->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-150">
                                    Update Status
                                </button>
                            </div>
                        </form>
                    </div>
                    
                    <!-- Appointment Details -->
                    <div class="bg-white border rounded-lg shadow-sm">
                        <div class="p-4 border-b bg-gray-50">
                            <h2 class="text-lg font-medium text-gray-800">Appointment Details</h2>
                        </div>
                        <div class="p-4">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Field</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Value</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($appointment->customValues as $value)
                                        <tr>
                                            <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">
                                                {{ $value->field->label }}
                                                @if($value->field->required)
                                                    <span class="text-red-500">*</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3 whitespace-normal text-sm text-gray-500">
                                                @if(is_array($value->value))
                                                    {{ implode(', ', $value->value) }}
                                                @elseif(is_bool($value->value))
                                                    {{ $value->value ? 'Yes' : 'No' }}
                                                @else
                                                    {{ $value->value }}
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
