<x-layout title="Dashboard">
    <h1 class="text-2xl font-bold">Welcome, {{ auth()->user()->name }}</h1>
    <p>Your role: {{ auth()->user()->role->value }}</p>
</x-layout>
