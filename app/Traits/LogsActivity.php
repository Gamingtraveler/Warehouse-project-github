<?php

namespace App\Traits;

use App\Models\StockLog;

/**
 * @method static void created(\Closure $callback)
 * @method static void updated(\Closure $callback)
 * @method static void deleting(\Closure $callback)
 */
trait LogsActivity
{
    public static function bootLogsActivity(): void
    {
        static::created(function ($model) {
            $qty = $model->quantity ?? 0;
            StockLog::create([
                'item_id'  => $model->getTable() === 'items' ? $model->id : null,
                'type'     => 'in',
                'quantity' => $qty,
                'date'     => now()->toDateString(),
                'notes'    => 'Tambah ' . class_basename($model) . ': ' . ($model->name ?? $model->id),
            ]);
        });

        static::updated(function ($model) {
            $diff = isset($model->quantity) ? ($model->quantity - $model->getOriginal('quantity')) : 0;
            StockLog::create([
                'item_id'  => $model->getTable() === 'items' ? $model->id : null,
                'type'     => $diff < 0 ? 'out' : 'in',
                'quantity' => abs($diff),
                'date'     => now()->toDateString(),
                'notes'    => 'Edit ' . class_basename($model) . ': ' . ($model->name ?? $model->id),
            ]);
        });

        static::deleting(function ($model) {
            $qty = $model->quantity ?? 0;
            StockLog::create([
                'item_id'  => $model->getTable() === 'items' ? $model->id : null,
                'type'     => 'out',
                'quantity' => $qty,
                'date'     => now()->toDateString(),
                'notes'    => 'Hapus ' . class_basename($model) . ': ' . ($model->name ?? $model->id),
            ]);
        });
    }
}