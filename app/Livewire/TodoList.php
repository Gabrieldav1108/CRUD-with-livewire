<?php

namespace App\Livewire;

use App\Models\Todo;
use Exception;
use Livewire\Component;
use Livewire\WithPagination;

class TodoList extends Component
{
    use WithPagination;
    protected $rules = [
        "name" => "required|min:3|max:50",
    ];
    public $name;
    public $search;
    public $editingTodoID;
    public $editingTodoName;

    public function create()
    {
        $validated = $this->validate();

        Todo::create($validated);

        $this->reset('name');

        session()->flash('success','Created');

        $this->reset();
    }

    public function delete($id)
    {

        try {
            Todo::findOrFail($id)->delete();
        } catch (Exception $e) {
            session()->flash('error', 'Failed to delete todo!');
            return;
        }
        session()->flash('success','Todo deleted suc');
    }

    public function edit($id)
    {
        try {
            $this->editingTodoID = $id;
            $this->editingTodoName = Todo::find($id)->name;
    
        } catch (Exception $e) {
            session()->flash('error', 'Failed to edit todo!');
            return;
        }
    }
    public function update()
    {
        try {
            $this->validateOnly($this->editingTodoName);
            Todo::find($this->editingTodoID)->update([
                'name' => $this->editingTodoName
            ]);
        } catch (Exception $e) {
            session()->flash('error', 'Failed to update todo!');
            return;
        }

        $this->cancelEdit();
    }

    public function cancelEdit()
    {
        $this->reset('editingTodoID', 'editingTodoName');
    }


    public function toggle($id)
    {
        $todo = Todo::Find($id);
        $todo->completed = !$todo->completed;
        $todo->save();
    }

    public function render()
    {
        $todos = Todo::latest()
        ->where('name', 'like', "%{$this->search}%")
        ->paginate(5);
        return view('livewire.todo-list', [
            'todos' => $todos,
        ]);
    }
}
