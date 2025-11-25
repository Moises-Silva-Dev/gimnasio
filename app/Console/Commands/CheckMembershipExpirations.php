<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\UserMembership;
use App\Models\Notification;
use App\Mail\MembershipReminderMail;
use App\Mail\MembershipExpiredMail;
use Illuminate\Support\Facades\Mail;

class CheckMembershipExpirations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'memberships:check-expirations';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Verifica vencimientos de membresías y envía notificaciones';

    /**
     * Execute the console command.
     */
public function handle()
{
    $today = now()->toDateString();
    $sevenDaysAfter = now()->addDays(7)->toDateString();

    // 1. Notificaciones de 7 días antes
    $sevenDays = UserMembership::where('end_date', $sevenDaysAfter)
        ->where('notified_7_days', false)
        ->get();


    foreach ($sevenDays as $membership) {

        // Crear notificación en la BD
        Notification::create([
            'gym_id' => $membership->gym_id,
            'user_id' => $membership->user_id,
            'title' => 'Tu membresía vence pronto',
            'message' => 'Tu membresía vence el día ' . \Carbon\Carbon::parse($membership->end_date)->translatedFormat('j \d\e F \d\e Y'),
            'type' => 'email',
        ]);

        // Enviar correo
        Mail::to($membership->user->email)
            ->send(new MembershipReminderMail($membership));

        // Marcar como enviada
        $membership->update(['notified_7_days' => true]);
    }

    // 2. Notificaciones del día que vence
    $dueToday = UserMembership::where('end_date', $today)
        ->where('notified_due_today', false)
        ->get();

    foreach ($dueToday as $membership) {

        Notification::create([
            'gym_id' => $membership->gym_id,
            'user_id' => $membership->user_id,
            'title' => 'Tu membresía vence hoy',
            'message' => 'Tu membresía vence hoy ' . \Carbon\Carbon::parse($today)->translatedFormat('j \d\e F \d\e Y'),
            'type' => 'email',
        ]);

        Mail::to($membership->user->email)
            ->send(new MembershipExpiredMail($membership));

        $membership->update(['notified_due_today' => true]);
    }
}


  

}
