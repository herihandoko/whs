<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\PermohonanBarang;
use App\Models\User;

class WorkOrderNotification extends Notification
{
    use Queueable;

    public $workOrder;
    public $type;
    public $message;

    /**
     * Create a new notification instance.
     */
    public function __construct(PermohonanBarang $workOrder, $type, $message = null)
    {
        $this->workOrder = $workOrder;
        $this->type = $type;
        $this->message = $message;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $url = route('work-order.show', $this->workOrder->id);
        
        return (new MailMessage)
            ->subject($this->getSubject())
            ->line($this->getMessage())
            ->action('Lihat Work Order', $url)
            ->line('Terima kasih telah menggunakan aplikasi kami!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'work_order_id' => $this->workOrder->id,
            'work_order_number' => $this->workOrder->nomor_permohonan,
            'type' => $this->type,
            'message' => $this->getMessage(),
            'requested_by' => $this->workOrder->requested_by,
            'keperluan' => $this->workOrder->keperluan,
            'status' => $this->workOrder->status,
            'url' => route('work-order.show', $this->workOrder->id),
        ];
    }

    /**
     * Get the database representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => $this->getSubject(),
            'message' => $this->getMessage(),
            'type' => 'work_order',
            'permohonan_barang_id' => $this->workOrder->id,
            'action' => $this->type,
            'data' => [
                'work_order_id' => $this->workOrder->id,
                'work_order_number' => $this->workOrder->nomor_permohonan,
                'type' => $this->type,
                'message' => $this->getMessage(),
                'requested_by' => $this->workOrder->requested_by,
                'keperluan' => $this->workOrder->keperluan,
                'status' => $this->workOrder->status,
                'url' => route('work-order.show', $this->workOrder->id),
            ],
            'lokasi_id' => $this->workOrder->lokasi_id,
        ];
    }

    /**
     * Get notification subject
     */
    private function getSubject(): string
    {
        switch ($this->type) {
            case 'submitted':
                return 'Work Order Baru Menunggu Approval';
            case 'approved':
                return 'Work Order Telah Disetujui';
            case 'cancelled':
                return 'Work Order Telah Dibatalkan';
            case 'closed':
                return 'Work Order Telah Ditutup';
            default:
                return 'Notifikasi Work Order';
        }
    }

    /**
     * Get notification message
     */
    private function getMessage(): string
    {
        if ($this->message) {
            return $this->message;
        }

        switch ($this->type) {
            case 'submitted':
                return "Work Order {$this->workOrder->nomor_permohonan} telah di-submit oleh {$this->workOrder->requested_by} dan menunggu approval Anda.";
            case 'approved':
                return "Work Order {$this->workOrder->nomor_permohonan} telah disetujui.";
            case 'cancelled':
                return "Work Order {$this->workOrder->nomor_permohonan} telah dibatalkan.";
            case 'closed':
                return "Work Order {$this->workOrder->nomor_permohonan} telah ditutup.";
            default:
                return "Ada update untuk Work Order {$this->workOrder->nomor_permohonan}.";
        }
    }
}
