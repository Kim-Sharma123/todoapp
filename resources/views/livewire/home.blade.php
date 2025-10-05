@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-center">
        <div class="todo-card p-4">
            <h3 class="text-center mb-4 fw-bold">Todo List</h3>

            <!-- Livewire Todo List Component -->
            <livewire:todo />
        </div>
    </div>
@endsection
