<?php

namespace App\Models;

use App\Domain\Enums\InquiryStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inquiry extends Model
{
    protected $fillable = [
        'name',
        'email',
        'contact_info',
        'service_id',
        'project_brief',
        'budget_range',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'service_id' => 'integer',
        ];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function statusEnum(): InquiryStatus
    {
        return InquiryStatus::tryFrom((string) $this->status) ?? InquiryStatus::New;
    }
}
