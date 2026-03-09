<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\UserMembership;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use App\Mail\MembershipExpiry7DaysReminderMail;
use Carbon\Carbon;

class MembershipExpiry7DaysReminder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'membership:7days-reminder';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Renew Now - Your SCCHS Membership expires in 7 Days';

    /**
     * Execute the console command.
     *
     * @return int
     */
  
    public function handle()
    {
        // Target date = today + 30 days
        $targetDate = Carbon::now()->addDays(7)->toDateString();

        // Get memberships expiring on that date
        $memberships = UserMembership::with(['user', 'plan'])
            ->whereDate('end_date', $targetDate)
             ->whereNull('notified_7days_at')
            ->get();

        if ($memberships->isEmpty()) {
            $this->info('No memberships expiring in 7 days.');
            return;
        }

        // Loop and send email
        foreach ($memberships as $membership) {
            $user = $membership->user;
            $plan = $membership->plan;

            if ($user && $user->email && $plan) {
                Mail::to($user->email)->send(new MembershipExpiry7DaysReminderMail($user, $membership, $plan));
                $this->info("Reminder sent to: {$user->email}");
                $membership->update(['notified_7days_at' => now()]);
            }
        }

        

        $this->info('All expiry reminders sent successfully.');
    }
}
