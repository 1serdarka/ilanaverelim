<?php

namespace App\Filament\Resources\ListingResource\Pages;

use App\Filament\Resources\ListingResource;
use App\Mail\ListingApprovedMail;
use App\Mail\ListingRejectedMail;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Mail;

class EditListing extends EditRecord
{
    protected static string $resource = ListingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function afterSave(): void
    {
        $listing = $this->record->fresh();
        $originalStatus = $listing->getOriginal('status') ?? 0;
        $newStatus = $listing->status;

        // Status değiştiyse e-posta gönder
        if ($originalStatus != $newStatus && $listing->user && $listing->user->email) {
            try {
                if ($newStatus == 1) {
                    // İlan onaylandı
                    Mail::to($listing->user->email)->send(new ListingApprovedMail($listing));
                } elseif ($newStatus == 2) {
                    // İlan reddedildi
                    Mail::to($listing->user->email)->send(new ListingRejectedMail($listing));
                }
            } catch (\Exception $e) {
                \Log::error('İlan bildirim e-postası gönderilemedi: ' . $e->getMessage());
            }
        }
    }
}
