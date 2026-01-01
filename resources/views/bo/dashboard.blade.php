@extends('layouts.bo')

@section('content')

@vite(['resources/css/app.css', 'resources/js/app.js'])

    <h1 class="text-2xl font-bold mb-6">Dashboard</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-4 rounded shadow">
            <h2 class="text-gray-600">Total Users</h2>
            <p class="text-2xl font-bold">120</p>
        </div>

        <div class="bg-white p-4 rounded shadow">
            <h2 class="text-gray-600">Active Services</h2>
            <p class="text-2xl font-bold">8</p>
        </div>

        <div class="bg-white p-4 rounded shadow">
            <h2 class="text-gray-600">API Requests</h2>
            <p class="text-2xl font-bold">4,560</p>
        </div>
    </div>


@endsection
