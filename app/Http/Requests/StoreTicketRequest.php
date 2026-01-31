<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTicketRequest extends FormRequest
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
            'type' => 'required|string|max:50',
            'title' => 'required|string|max:120',
            'description' => 'required|string',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'priority' => 'required|string|in:Baixa,Média,Alta',
            'system' => 'nullable|string|max:100',
            'environment' => 'nullable|string|max:50',
            'list_id' => 'nullable|string',
            'attachments' => 'nullable|array',
            'attachments.*' => 'file|max:10240|mimes:jpg,jpeg,png,pdf,doc,docx,txt', // 10MB max
        ];
    }
}
