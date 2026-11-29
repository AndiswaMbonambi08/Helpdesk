<?php

namespace App\Http\Requests;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manage', $this->route('ticket'));
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(TicketStatus::class)],
            'priority' => ['required', Rule::enum(TicketPriority::class)],
            // Tickets can only be assigned to staff, and can be left unassigned.
            'assigned_to' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->whereIn('role', ['agent', 'admin']),
            ],
        ];
    }
}