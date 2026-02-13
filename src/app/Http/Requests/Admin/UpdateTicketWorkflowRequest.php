<?php

namespace App\Http\Requests\Admin;

use App\Domain\Tickets\Enums\TicketPriority;
use App\Domain\Tickets\Enums\TicketStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTicketWorkflowRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
      public function rules(): array
    {
        return [
            'status' => [
                'required',
                Rule::in(array_map(fn ($c) => $c->value, TicketStatus::cases())),
            ],
            'priority' => [
                'required',
                Rule::in(array_map(fn ($c) => $c->value, TicketPriority::cases())),
            ],
        ];
    }
}
