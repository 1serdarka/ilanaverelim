<?php

namespace App\Filament\Resources\ReviewResource\Pages;

use App\Filament\Resources\ReviewResource;
use App\Mail\ReviewApprovedMail;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Mail;

class EditReview extends EditRecord
{
    protected static string $resource = ReviewResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function afterSave(): void
    {
        $review = $this->record->fresh();
        $originalApproved = $review->getOriginal('is_approved') ?? false;
        $newApproved = $review->is_approved;

        // Onay durumu değiştiyse ve onaylandıysa e-posta gönder
        if (!$originalApproved && $newApproved && $review->email) {
            try {
                Mail::to($review->email)->send(new ReviewApprovedMail($review));
            } catch (\Exception $e) {
                \Log::error('Yorum onay bildirim e-postası gönderilemedi: ' . $e->getMessage());
            }
        }
    }
}
