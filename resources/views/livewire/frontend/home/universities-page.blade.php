<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new
#[Layout('components.layouts.frontend-inside')]
class extends Component {
    //
}; ?>

<div class="pt-24 min-h-screen bg-gray-50">
    @livewire('components.universities')
</div>
