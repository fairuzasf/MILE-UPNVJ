<?php

namespace App\Console\Commands;

use App\Mail\DeadlineReminderMail;
use App\Models\deadline;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendDeadlineReminders extends Command
{
    protected $signature = 'mkwk:send-deadline-reminders {--deadline_id=}'; 
    protected $description = 'Mengirim pengingat email otomatis ke mahasiswa yang belum submit dalam 24 jam sebelum deadline';

    public function handle(): int
    {
        if ($deadlineId = $this->option('deadline_id')) {
            $upcomingDeadlines = Deadline::where('id', $deadlineId)->get();
        } else {
        $upcomingDeadlines = Deadline::where('due_at', '>', now())
            ->where('due_at', '<=', now()->addHours(24))
            ->whereNull('reminder_sent_at')
            ->get();
        }

        if ($upcomingDeadlines->isEmpty()) {
            $this->info('Tidak ada deadline mendesak yang perlu dikirimkan pengingat.');
            return self::SUCCESS;
        }

        foreach ($upcomingDeadlines as $deadline) {
            $students = $deadline->usersWhoHaveNotSubmitted();

            if ($students->isEmpty()) {
                $this->info("Semua mahasiswa sudah mengumpulkan untuk: {$deadline->title}");
                continue;
            }

            foreach ($students as $student) {
                Mail::to($student->email)->send(new DeadlineReminderMail($student, $deadline));
            }

            $deadline->update(['reminder_sent_at' => now()]);
            $this->info("Pengingat terkirim ke {$students->count()} mahasiswa untuk: {$deadline->title}");
        }

        return self::SUCCESS;
    }
}