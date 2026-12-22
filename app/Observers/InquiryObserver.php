<?php

namespace App\Observers;

use App\Models\Inquiry;
use App\Models\User;
use Filament\Notifications\Notification;

class InquiryObserver
{
    public function created(Inquiry $inquiry): void
    {
        Notification::make()
            ->title('New inquiry from '.$inquiry->name)
            ->body(\App\Support\BudgetParser::label($inquiry->budget_range) ?: 'No budget given')
            ->sendToDatabase(User::all());
    }
}
