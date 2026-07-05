<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * ContactRequest — FormRequest with strict validation rules.
 *
 * Security notes:
 * - max() limits prevent oversized payloads
 * - regex on phone prevents injection
 * - 'in' on subject prevents unexpected values
 * - All rules are whitelisted (no mass assignment blindness)
 */
class ContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Public form — any visitor may submit
    }

    public function rules(): array
    {
        return [
            // Honeypot (should be empty)
            'website' => ['nullable', 'string', 'max:0'],

            'name'    => ['required', 'string', 'min:2', 'max:120'],
            'email'   => ['required', 'email:rfc,dns', 'max:254'],
            'phone'   => ['nullable', 'string', 'regex:/^[\d\s\+\(\)\-\.]{6,30}$/'],
            'company' => ['nullable', 'string', 'max:200'],
            'subject' => [
                'required',
                'string',
                'in:Product Enquiry,Bulk Aggregate Order,Delivery Quote,Quality Certification,Site Clearance,General Enquiry',
            ],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'    => 'Please enter your full name.',
            'name.min'         => 'Your name must be at least 2 characters.',
            'email.required'   => 'Please enter a valid email address.',
            'email.email'      => 'The email address format is invalid.',
            'phone.regex'      => 'Please enter a valid phone number.',
            'subject.required' => 'Please select an enquiry type.',
            'subject.in'       => 'Please select a valid enquiry type.',
            'message.required' => 'Please enter your message.',
            'message.min'      => 'Your message should be at least 10 characters.',
            'message.max'      => 'Your message is too long (maximum 5,000 characters).',
        ];
    }

    /**
     * Sanitize inputs before validation.
     * Strips HTML tags from all string fields.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'name'    => strip_tags($this->name ?? ''),
            'company' => strip_tags($this->company ?? ''),
            'message' => strip_tags($this->message ?? ''),
        ]);
    }
}
