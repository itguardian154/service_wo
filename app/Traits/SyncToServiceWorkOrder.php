<?php

namespace App\Traits;

use App\Jobs\SyncTransactionChange;

trait SyncToServiceWorkOrder
{
    public function syncToServiceWorkOrder($data, string $action, string $classTransaction)
    {
        SyncTransactionChange::dispatch($data, $action, $classTransaction);
    }
}
