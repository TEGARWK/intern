<?php

namespace App\Notifications;

use App\Models\WeeklyReport;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class LogbookApprovedNotification extends Notification
{
    use Queueable;

    public $weeklyReport;

    /**
     * Create a new notification instance.
     */
    public function __construct(WeeklyReport $weeklyReport)
    {
        $this->weeklyReport = $weeklyReport;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        // Using database notification, you can add 'mail' if mailing is setup
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $internName = $this->weeklyReport->intern->full_name ?? 'Mahasiswa';
        $weekNumber = $this->weeklyReport->week_number;

        return [
            'weekly_report_id' => $this->weeklyReport->id,
            'intern_id'        => $this->weeklyReport->intern_id,
            'title'            => 'Laporan Mingguan Disetujui',
            'message'          => "Laporan Mingguan $internName (Minggu ke-$weekNumber) telah disetujui (Approved) oleh System Administrator.",
            'action_url'       => route('dosen.logbook.show', $this->weeklyReport->id),
            'type'             => 'logbook_approved'
        ];
    }
}
