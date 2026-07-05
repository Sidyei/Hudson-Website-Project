<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * ContactInquiry Model
 *
 * Stores all contact form submissions.
 * Only whitelisted fields are mass-assignable (guarded by default).
 */
class ContactInquiry extends Model
{
    use HasFactory;

    protected $table = 'contact_inquiries';

    /**
     * Explicit fillable — never use guarded=[].
     * This is the only safe mass-assignment pattern.
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'company',
        'subject',
        'message',
        'ip_address',
        'user_agent',
    ];

    /**
     * Cast email to lowercase on retrieval.
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Mutator: always store email lowercase to avoid duplicates.
     */
    public function setEmailAttribute(string $value): void
    {
        $this->attributes['email'] = strtolower(trim($value));
    }
}
