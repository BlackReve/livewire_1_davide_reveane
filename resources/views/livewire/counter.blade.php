<div class="card shadow text-center p-4">
    <h2 class="mb-3">Counter</h2>

    <h1 class="display-1 fw-bold">{{ $count }}</h1>

    {{-- Azioni +1 / -1 --}}
    <div class="d-flex justify-content-center gap-2 my-3">
        <button class="btn btn-danger" wire:click="decrement">-1</button>
        <button class="btn btn-success" wire:click="increment">+1</button>
    </div>

    {{-- Azioni +X / -X con parametro --}}
    <div class="d-flex justify-content-center align-items-center gap-2 my-3">
        <button class="btn btn-outline-danger" wire:click="decrementBy(5)">-5</button>
        <button class="btn btn-outline-success" wire:click="incrementBy(5)">+5</button>
        <button class="btn btn-outline-danger" wire:click="decrementBy(10)">-10</button>
        <button class="btn btn-outline-success" wire:click="incrementBy(10)">+10</button>
    </div>

    {{-- Azioni +X / -X con valore scelto dall'utente --}}
    <div class="d-flex justify-content-center align-items-center gap-2 my-3">
        <button class="btn btn-danger" wire:click="decrementBy({{ $number }})">-{{ $number }}</button>
        <input type="number" class="form-control w-25 text-center" wire:model.live="number" min="1">
        <button class="btn btn-success" wire:click="incrementBy({{ $number }})">+{{ $number }}</button>
    </div>
</div>
