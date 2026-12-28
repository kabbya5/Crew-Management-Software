<?php
namespace App\Console\Commands;

use App\Models\Agency;
use App\Models\CrewDocument;
use App\Models\CrewStcw;
use App\Models\User;
use App\Notifications\MaritimeExpiryNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

/** Scheduled in-app alerts. Requires production cron + Laravel Scheduler. */
class SendMaritimeExpiryAlerts extends Command
{
    protected $signature = 'hrms:expiry-alerts {--dry-run : Check alerts without writing notifications}';
    protected $description = 'Find upcoming/expired maritime certificates and notify authorized recruiters.';

    public function handle(): int
    {
        $today = now()->startOfDay();
        $count = 0;
        foreach ([CrewDocument::class => 'crew_document', CrewStcw::class => 'crew_stcw'] as $class => $recordType) {
            $class::query()->with('crew')->whereNotNull('expiry_date')
                ->whereDate('expiry_date', '<=', $today->copy()->addDays(90)->toDateString())
                ->where('no_expiry', false)->chunkById(100, function ($certificates) use ($today, $recordType, &$count) {
                    foreach ($certificates as $certificate) {
                        $crew = $certificate->crew;
                        if (!$crew) continue;
                        $remaining = (int) $today->diffInDays($certificate->expiry_date, false);
                        $bucket = $remaining <= 0 ? 'expired' : ($remaining <= 7 ? '7-days' : ($remaining <= 30 ? '30-days' : '90-days'));
                        $eventName = 'expiry.'.$bucket;
                        if (DB::table('tenant_audit_logs')->where('action', $eventName)
                            ->where('subject_type', $recordType)->where('subject_id', $certificate->id)->exists()) continue;

                        $recipients = User::where('role', 'admin')
                            ->orWhereHas('roles', fn ($q) => $q->whereIn('slug', ['super-admin', 'platform-admin']))->get();
                        $agency = null;
                        if ($crew->agency_id) {
                            $agency = Agency::with('user')->find($crew->agency_id);
                            if ($agency && $agency->status === 'approved' && $agency->user) $recipients->push($agency->user);
                        }
                        if ($recipients->isEmpty()) continue;
                        $title = $recordType === 'crew_document'
                            ? ($certificate->custom_name ?: $certificate->document_type)
                            : $certificate->course_name;
                        $count++;
                        if ($this->option('dry-run')) continue;

                        DB::transaction(function () use ($crew, $certificate, $recordType, $eventName, $title, $recipients, $agency) {
                            foreach ($recipients->unique('id') as $person) {
                                $agencyOwner = $crew->agency_id && $person->id === $agency?->user_id;
                                $link = $agencyOwner
                                    ? route('agency.crews.edit', $crew->id)
                                    : route('admin.crews.view', $crew->id);
                                Notification::send($person, new MaritimeExpiryNotification(
                                    $crew->full_name, $title, $certificate->expiry_date->format('Y-m-d'), $link
                                ));
                            }
                            DB::table('tenant_audit_logs')->insert([
                                'actor_id' => null,
                                'organization_type' => $crew->agency_id ? 'agency' : null,
                                'organization_id' => $crew->agency_id,
                                'action' => $eventName,
                                'subject_type' => $recordType,
                                'subject_id' => $certificate->id,
                                'metadata' => json_encode(['crew_id' => $crew->id, 'expiry' => $certificate->expiry_date->format('Y-m-d')]),
                                'ip_address' => null, 'created_at' => now(), 'updated_at' => now(),
                            ]);
                        });
                    }
                });
        }
        $this->info(($this->option('dry-run') ? 'Pending alerts: ' : 'Alerts delivered: ').$count);
        return self::SUCCESS;
    }
}
