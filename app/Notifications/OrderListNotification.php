<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\OrderList;

class OrderListNotification extends Notification
{
    use Queueable;

    public $orderList;
    public $action;

    /**
     * Create a new notification instance.
     */
    public function __construct(OrderList $orderList, $action)
    {
        $this->orderList = $orderList;
        $this->action = $action;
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
        $url = route('order-list.show', $this->orderList->id);
        
        return (new MailMessage)
            ->subject('Order List ' . ucfirst($this->action))
            ->line('Order List ' . $this->orderList->nomor_ol . ' telah ' . $this->action)
            ->line('Unit: ' . $this->orderList->unit_code . ' - ' . $this->orderList->unit_name)
            ->action('Lihat Detail', $url)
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
            'title' => 'Order List ' . ucfirst($this->action),
            'message' => "Order List {$this->orderList->nomor_ol} telah {$this->action}",
            'type' => 'order_list',
            'order_list_id' => $this->orderList->id,
            'action' => $this->action,
            'unit_code' => $this->orderList->unit_code,
            'unit_name' => $this->orderList->unit_name
        ];
    }
} 