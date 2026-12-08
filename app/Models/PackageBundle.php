<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PackageBundle extends Model
{
    protected $fillable = ['bundle_package_id', 'component_package_id', 'label', 'value_cents', 'sort_order'];

    public function bundle(): BelongsTo
    {
        return $this->belongsTo(Package::class, 'bundle_package_id');
    }

    public function component(): BelongsTo
    {
        return $this->belongsTo(Package::class, 'component_package_id');
    }
}
