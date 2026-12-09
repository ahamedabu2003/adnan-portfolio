@extends('layouts.admin')

@section('page-title', 'Skill Details')

@section('content')
<div class="admin-card p-6 max-w-2xl">
    <h2 class="text-lg font-semibold text-gray-800 mb-6">{{ $skill->name }}</h2>

    <div class="bg-surface/50 rounded-lg p-6">
        <p class="text-sm text-gray-600 mb-3">Proficiency</p>
        <div class="w-full bg-gray-200 rounded-full h-2">
            <div class="bg-indigo-600 h-2 rounded-full transition-width" style="width: {{ $skill->percentage }}%"></div>
        </div>
        <p class="text-xs text-gray-500 mt-2">{{ $skill->percentage }}%</p>
    </div>

    <div class="mt-6 pt-6 border-t border-gray-200">
        <p class="text-sm text-gray-600">Skill ID: {{ $skill->id }}</p>
    </div>
</div>
@endsection