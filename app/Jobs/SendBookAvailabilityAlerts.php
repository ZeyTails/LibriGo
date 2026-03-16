<?php

namespace App\Jobs;

use App\Mail\BookAvailableMail;
use App\Models\BookAvailabilityAlert;
use App\Models\PhysicalBook;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendBookAvailabilityAlerts implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public int $physicalBookId,
    ) {
    }

    public function handle(): void
    {
        $physicalBook = PhysicalBook::query()
            ->with('book')
            ->find($this->physicalBookId);

        if (!$physicalBook || (int) $physicalBook->copies_available <= 0 || !$physicalBook->book) {
            return;
        }

        BookAvailabilityAlert::query()
            ->with(['user', 'book'])
            ->where('book_id', $physicalBook->book_id)
            ->whereNull('notified_at')
            ->chunkById(100, function ($alerts) use ($physicalBook) {
                foreach ($alerts as $alert) {
                    if (!$alert->user || !$alert->book) {
                        continue;
                    }

                    Mail::to($alert->user->email)->send(
                        new BookAvailableMail($alert->user, $alert->book, (int) $physicalBook->copies_available)
                    );

                    $alert->update([
                        'notified_at' => now(),
                    ]);
                }
            });
    }
}
