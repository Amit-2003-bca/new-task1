<?php

namespace App\Models\Concerns;

use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

trait LogsAdminActivity
{
    use LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('admin')
            ->logAll()
            ->logOnlyDirty()
            ->dontLogIfAttributesChangedOnly([
                'updated_at'
            ]);
    }
}
