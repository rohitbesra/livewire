<div>
    @if (session('users.create'))
        <div class="alert alert-success">
            {{ session('users.create') }}
        </div>
    @endif

    <input type="text" wire:model.debounce.300ms="username" x-data x-ref="usernameInput" placeholder="Enter username"
        autocomplete="off" style="width: 200px;">
    @error('username')
        <div style="color: red;">{{ $message }}</div>
    @enderror



    <button wire:click="save">Save</button>

    <ul>
        @forelse ($takenUsernames as $name)
            <li>{{ $name }}</li>
        @empty
            <li>No usernames taken</li>
        @endforelse
    </ul>

    <script>
        window.addEventListener('username-cleared', () => {
            document.querySelector('[x-ref="usernameInput"]').value = '';
        });
    </script>

</div>
