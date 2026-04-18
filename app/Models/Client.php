<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Illuminate\Support\Str;

class Client extends Model
{
    use LogsActivity;

    protected static function booted()
    {
        static::creating(function ($client) {
            $client->portal_token = Str::random(32);
        });
    }


    protected $fillable = [
        'name',
        'email',
        'phone',
        'company',
        'notes',
    ];

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'email', 'company'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function getPortalUrlAttribute(): string
    {
        return route('portal.show', $this->portal_token);
    }
}
