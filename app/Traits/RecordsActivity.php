<?php

namespace App\Traits;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

trait RecordsActivity
{
    protected function audit($action, $target = null, $metadata = [])
    {
        return AuditLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'target_table' => $target instanceof \Illuminate\Database\Eloquent\Model ? $target->getTable() : (is_string($target) ? $target : 'system'),
            'target_id' => $target instanceof \Illuminate\Database\Eloquent\Model ? $target->id : null,
            'metadata' => is_array($metadata) ? json_encode($metadata) : $metadata,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}
