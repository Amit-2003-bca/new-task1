<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\LogsAdminActivity;

class Footer extends Model
{
    use HasFactory, LogsAdminActivity;

    public function getFooterLogoAttribute($value) {
        return $value ? asset('backend/admin/images/footer/' . $value) : null;
    }
}
