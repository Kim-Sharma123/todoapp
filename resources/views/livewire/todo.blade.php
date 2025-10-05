<div>
    <form wire:submit.prevent="addTask" class="d-flex mb-4">
        <input type="text" wire:model="task" class="form-control rounded-start" placeholder="Enter new task">
        <button type="submit" class="btn btn-primary rounded-end ms-2">
            {{ $editingTaskIndex === null ? 'Add' : 'Update' }}
        </button>
    </form>

    <ul class="list-group">
        @foreach($tasks as $index => $task)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <span>{{ $task }}</span>
                <div class="d-flex gap-2">
                    <button wire:click="editTask({{ $index }})" class="btn btn-success btn-sm">Edit</button>
                    <button wire:click="deleteTask({{ $index }})" class="btn btn-danger btn-sm">Delete</button>
                </div>
            </li>
        @endforeach
    </ul>
</div>
