<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\UserMembership;
use App\Mail\GracePeriodNotificationMail;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class MembershipGraseReminder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'membership:grace-reminder';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send email to users when they enter grace period after membership expiry.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $today = Carbon::today();

        $graceMemberships = UserMembership::where('end_date', '<', $today)
            ->where('grace_end_date', '>=', $today)
            ->whereNull('notified_grace_at')
            ->get();

        foreach ($graceMemberships as $membership) {
            $user = $membership->user;
            $plan = $membership->plan;

            if ($user && $user->email) {
                Mail::to($user->email)->send(new GracePeriodNotificationMail($membership, $plan));

                $membership->notified_grace_at = now();
                $membership->save();

                $this->info("Grace period email sent to: {$user->email}");
            }
        }

        return Command::SUCCESS;
    }
}
