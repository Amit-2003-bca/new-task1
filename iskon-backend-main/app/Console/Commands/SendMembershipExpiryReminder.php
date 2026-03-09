<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\UserMembership;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use App\Mail\MembershipExpiryReminderMail;
use Carbon\Carbon;

class SendMembershipExpiryReminder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    // protected $signature = 'command:name';
    protected $signature = 'membership:expiry-reminder';

    /**
     * The console command description.
     *
     * @var string
     */
    // protected $description = 'Command description';
    protected $description = 'Renew Now - Your SCCHS Membership expires in 30 Days';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        // Target date = today + 30 days
        $targetDate = Carbon::now()->addDays(30)->toDateString();

        // Get memberships expiring on that date
        $memberships = UserMembership::with(['user', 'plan'])
            ->whereDate('end_date', $targetDate)
             ->whereNull('notified_30days_at')
            ->get();

        if ($memberships->isEmpty()) {
            $this->info('No memberships expiring in 30 days.');
            return;
        }

        // Loop and send email
        foreach ($memberships as $membership) {
            $user = $membership->user;
            $plan = $membership->plan;

            if ($user && $user->email && $plan) {
                Mail::to($user->email)->send(new MembershipExpiryReminderMail($user, $membership, $plan));
                $this->info("Reminder sent to: {$user->email}");
                $membership->update(['notified_30days_at' => now()]);
                // $membership->update([
                //     'notified_30days_at' => now(),
                //     'status' => 'reminder_sent_30' // or use a numeric value like 2
                // ]);
            }
        }

        

        $this->info('All expiry reminders sent successfully.');
    }
}
