<?php

namespace App\Livewire;

use Livewire\Component;

class Todo extends Component
{
    public $tasks = [];
    public $task = '';
    public $editingTaskIndex = null;

    public function mount()
    {
        // Persist data using session for simplicity
        $this->tasks = session()->get('tasks', []);
    }

    public function addTask()
    {
        if (!empty($this->task)) {
            $this->tasks[] = $this->task;
            session(['tasks' => $this->tasks]);
            $this->task = '';
            return redirect()->route('home');
        }
    }

    public function editTask($index)
    {
        $this->editingTaskIndex = $index;
        $this->task = $this->tasks[$index];
    }

    public function updateTask()
    {
        if ($this->editingTaskIndex !== null) {
            $this->tasks[$this->editingTaskIndex] = $this->task;
            session(['tasks' => $this->tasks]);
            $this->task = '';
            $this->editingTaskIndex = null;
        }
    }

    public function deleteTask($index)
    {
        unset($this->tasks[$index]);
        $this->tasks = array_values($this->tasks);
        session(['tasks' => $this->tasks]);
    }

    public function render()
    {
        return view('livewire.todo');
    }
}
