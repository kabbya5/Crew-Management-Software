<?php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

/** Internal, non-email notification. No certificate/passport numbers are disclosed. */
class MaritimeExpiryNotification extends Notification
{
    use Queueable;
    public function __construct(
        public string $crewName,
        public string $documentType,
        public string $expiresOn,
        public string $safeLink,
    ) {}

    public function via(object $notifiable): array { return ['database']; }
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'maritime_document_expiry',
            'title' => 'Maritime Document Expiry',
            'message' => $this->crewName.' — '.$this->documentType.' expires '.$this->expiresOn,
            'url' => $this->safeLink,
        ];
    }
}
