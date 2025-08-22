<x-app-layout>
    <x-slot name="header">
        <h2>{{ __('Dashboard') }}</h2>
    </x-slot>

    <div>
        <p>Welcome, {{ auth()->user()->name }}! You are logged in as a normal user.</p>
    </div>
</x-app-layout>