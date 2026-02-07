<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class HealthService extends BaseService
{
    /**
     * Check application health status.
     *
     * @return array{app: bool, database: bool, cache: bool}
     */
    public function checkHealth(): array
    {
        return [
            'app' => true,
            'database' => $this->checkDatabase(),
            'cache' => $this->checkCache(),
        ];
    }

    /**
     * Check database connectivity.
     */
    private function checkDatabase(): bool
    {
        try {
            DB::connection()->getPdo();

            return true;
        }
        catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Check cache connectivity.
     */
    private function checkCache(): bool
    {
        try {
            Cache::put('health_check', true, 1);

            return Cache::get('health_check') === true;
        }
        catch (\Throwable $e) {
            return false;
        }
    }
}
