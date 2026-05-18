<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class EmployeeDocument extends Model
{
    use HasUuids;

    protected $table = 'employee_documents';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'employee_id', 'document_type_id', 'document_name', 'document_number',
        'issue_date', 'expiry_date', 'issuing_authority', 'file_path', 'file_size',
        'mime_type', 'verification_status', 'verified_by', 'verified_at', 'notes',
        'created_by', 'updated_by',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function documentType(): BelongsTo
    {
        return $this->belongsTo(DocumentType::class, 'document_type_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}