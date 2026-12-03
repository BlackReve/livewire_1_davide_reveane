<?php

namespace App\Livewire;

use Livewire\Component;

class Counter extends Component
{
    public $count = 0;

    // Valore usato dalle azioni +X e -X
    public $number = 5;

    public function increment()
    {
        $this->count++;
    }

    public function decrement()
    {
        $this->count--;
    }

    public function incrementBy($value)
    {
        $this->count += (int) $value;
    }

    public function decrementBy($value)
    {
        $this->count -= (int) $value;
    }

    public function render()
    {
        return view('livewire.counter');
    }
}
