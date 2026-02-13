<?php

namespace App\View\Components\Admin;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\View\Component;
use Illuminate\View\View;

final class TicketsTable extends Component
{
    public function __construct(
        public LengthAwarePaginator $tickets
    ) {}

    public function render(): View
    {
        return view('components.admin.tickets-table');
    }
}
