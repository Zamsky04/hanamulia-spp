<?php

namespace App\Notifications;

use App\Channels\WhacenterChannel;
use App\Services\WhacenterService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;

class TagihanNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    private $tagihan;
    public function __construct($tagihan)
    {
        $this->tagihan = $tagihan;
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
        return (new MailMessage)
            ->line('The introduction to the notification.')
            ->action('Notification Action', url('/'))
            ->line('Thank you for using our application!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'tagihan_id' => $this->tagihan->id,
            'title' => 'Tagihan SPP ' . $this->tagihan->siswa->nama,
            'messages' => 'Tagihan SPP Bulan' . $this->tagihan->tanggal_tagihan->translatedFormat('F Y'),
            'url' => route('wali.tagihan.show', $this->tagihan->id),
        ];
    }

    // public function toWhacenter($notifiable)
    // {
    //     $url = URL::temporarySignedRoute(
    //         'login.url',  // Pastikan rute ini sama dengan rute login di bawah
    //         now()->addDays(10),
    //         [
    //             'pembayaran_id' => $this->tagihan->id,
    //             'user_id' => $notifiable->id,
    //             'url' => route('pembayaran.show', $this->tagihan->id),
    //         ]
    //     );
    //     $bulanTagihan = $this->tagihan->tanggal_tagihan->translatedFormat('F Y');
    //     return (new WhacenterService())
    //         ->to($notifiable->nohp)
    //         ->line("Assalamu'alaikum,")
    //         ->line("Berikut kami kirim informasi tagihan spp untuk bulan " . $bulanTagihan . 'atas nama ' . $this->tagihan->siswa->nama)
    //         ->line('Jika sudah melakukan pembayaran silahkan klik link berikut : ' . $url)
    //         ->line('Link ini berlaku selama 10 hari.')
    //         ->line("JANGAN BERIKAN LINK INI KEPADA SIAPAPUN.");
    // }
}
