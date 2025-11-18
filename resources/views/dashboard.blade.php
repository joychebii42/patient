 
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Dashboard - {{ Auth::user()->name }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style> body { font-family: 'Nunito', sans-serif; } </style>
</head>
<body class="antialiased bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-100">
    <div class="min-h-screen">
        <nav class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('dashboard') }}" class="flex items-center">
                            <svg class="h-8 w-auto text-red-600" viewBox="0 0 651 192" fill="none" xmlns="http://www.w3.org/2000/svg"><g clip-path="url(#clip0)" fill="#EF3B2D"><path d="M248.032 44.676h-16.466v100.23h47.394v-14.748h-30.928V44.676z"/></g></svg>
                            <span class="ml-3 font-semibold text-lg">Patient Portal</span>
                        </a>
                        <div class="hidden sm:block ml-6">
                            <div class="text-sm">Welcome back, <span class="font-medium">{{ Auth::user()->name }}</span></div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">{{ Auth::user()->email }}</div>
                        </div>
                    </div>

                    <div class="flex items-center space-x-4">
                        <a href="{{ url('/profile') }}" class="hidden sm:inline-block px-3 py-1 rounded-md text-sm bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600">Profile</a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="px-3 py-1 rounded-md text-sm bg-red-600 text-white hover:bg-red-700">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>

        <header class="bg-white dark:bg-gray-800 shadow">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                <h1 class="text-2xl font-semibold">Your Dashboard</h1>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Overview of appointments, messages and account information.</p>
            </div>
        </header>

        <main>
            <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                    <!-- Profile Card -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h2 class="text-lg font-medium">Profile</h2>
                        <div class="mt-3 text-sm text-gray-600 dark:text-gray-400">
                            <p class="font-medium">{{ Auth::user()->name }}</p>
                            <p class="mt-1">{{ Auth::user()->email }}</p>
                            <p class="mt-2 text-xs text-gray-500 dark:text-gray-500">Member since {{ Auth::user()->created_at->format('M j, Y') }}</p>
                        </div>
                        <div class="mt-4">
                            <a href="{{ url('/profile') }}" class="inline-block px-3 py-2 bg-indigo-600 text-white rounded-md text-sm hover:bg-indigo-700">Manage Profile</a>
                        </div>
                    </div>

                    <!-- Appointments Card -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <div class="flex items-center justify-between">
                            <h2 class="text-lg font-medium">Add Patient</h2>
                            <a href="{{ route('patients.index') }}" class="text-sm text-indigo-600 hover:underline">View all</a>
                        </div>

                        @php
                            // sample data if controller doesn't provide appointments
                            $appointments = $appointments ?? [
                                ['id' => 1, 'doctor' => 'Dr. Smith', 'date' => '2024-08-15 10:00 AM'],
                                ['id' => 2, 'doctor' => 'Dr. Jones', 'date' => '2024-09-02 02:30 PM'],
                            ];
                        @endphp

                        @if (empty($appointments))
                            <div class="mt-4 text-sm text-gray-500 dark:text-gray-400">No upcoming appointments.</div>
                        @else
                            <ul class="mt-4 space-y-3">
                                @foreach ($appointments as $appt)
                                    <li class="flex items-center justify-between bg-gray-50 dark:bg-gray-900 p-3 rounded-md">
                                        <div>
                                            <div class="text-sm font-medium">{{ $appt['doctor'] }}</div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400">{{ $appt['date'] }}</div>
                                        </div>
                                        <div class="text-sm">
                                            <a href="{{ url('/appointments/'.$appt['id']) }}" class="text-indigo-600 hover:underline">Details</a>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    <!-- Messages Card -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <div class="flex items-center justify-between">
                            <h2 class="text-lg font-medium">Messages</h2>
                            <a href="{{ url('/messages') }}" class="text-sm text-indigo-600 hover:underline">Inbox</a>
                        </div>
                        <div class="mt-4 text-sm text-gray-500 dark:text-gray-400">
                            You have no new messages.
                        </div>
                    </div>
                </div>

                <!-- Additional content: quick actions and recent activity -->
                <div class="mt-8 grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <div class="lg:col-span-2 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-lg font-medium">Recent Activity</h3>
                        <div class="mt-4 text-sm text-gray-600 dark:text-gray-400">
                            <ul class="space-y-3">
                                <li class="flex items-start">
                                    <div class="flex-shrink-0 w-2.5 h-2.5 bg-indigo-500 rounded-full mt-2 mr-3"></div>
                                    <div>
                                        <div class="text-sm">No recent activity to show.</div>
                                        <div class="text-xs text-gray-500">Activities like appointment changes or messages will appear here.</div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-lg font-medium">Quick Actions</h3>
                        <div class="mt-4 space-y-2">
                            <a href="{{ url('/appointments/create') }}" class="block w-full text-left px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 text-sm">Book Appointment</a>
                            <a href="{{ url('/messages/compose') }}" class="block w-full text-left px-4 py-2 bg-yellow-500 text-white rounded-md hover:bg-yellow-600 text-sm">Send Message</a>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
