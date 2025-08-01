<?php

namespace App\Livewire\Users;

use Livewire\Component;
use App\Models\User;

class Create extends Component
{
    public $username = '';
    public $isTaken = false;
    public $takenUsernames = [];

    public function mount()
    {
        // Fetch and normalize all existing usernames
        $this->takenUsernames = User::pluck('name')->map(function ($name) {
            return strtolower(trim($name));
        })->toArray();
    }

    public function updatedUsername()
    {
        $input = strtolower(trim($this->username));
        $this->isTaken = in_array($input, $this->takenUsernames);
    }

    public function save()
    {
        if ($this->username == '') {
            $this->addError('username', 'Username is required.');
            return;
        }

        if ($this->isTaken) {
            $this->addError('username', 'This username is already taken.');
            return;
        }

        User::create(['name' => $this->username]);

        $this->takenUsernames[] = strtolower(trim($this->username));
        $this->username = '';
        $this->isTaken = false;

        $this->dispatchBrowserEvent('username-cleared');

        session()->flash('users.create', 'User created successfully.');
    }

    public function render()
    {
        return view('livewire.users.create');
    }
}
