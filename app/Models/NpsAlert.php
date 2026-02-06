<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use App\Enums\WpPostStatus;

class NpsAlert extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * This allows us to safely use:
     *   NpsAlert::updateOrCreate(...)
     */
    protected $fillable = [
        'nps_id',
        'title',
        'park_code',
        'category',
        'url',
        'description',
        'last_indexed_at',
        'wp_post_id',
        'wp_status',
        'last_synced_at',
        'sync_source',
    ];

    /**
     * Attribute casting.
     *
     * Tells Eloquent which fields are dates (Carbon instances).
     */
    protected $casts = [
        'last_indexed_at' => 'datetime',
        'last_synced_at'  => 'datetime',
        'wp_status' => WpPostStatus::class,
    ];

    /**
     * Convenience: is this alert published on WordPress?
     */
    public function isPublishedOnWordPress(): bool
    {
        return $this->wp_status === 'publish';
    }

    /**
     * Convenience: has this alert ever been synced to WordPress?
     */
    public function hasBeenSynced(): bool
    {
        return ! is_null($this->last_synced_at);
    }

    /**
     * Scope: filter by park code.
     *
     * Usage:
     *   NpsAlert::forPark('cane')->get();
     */
    public function scopeForPark(Builder $query, string $parkCode)
    {
        return $query->where('park_code', $parkCode);
    }

    /**
     * Scope: only alerts published on WordPress.
     */
    public function scopePublishedOnWordPress(Builder $query)
    {
        return $query->where('wp_status', 'publish');
    }

    /**
     * Scope: alerts that are not yet published on WordPress.
     */
    public function scopeUnpublishedOnWordPress(Builder $query)
    {
        return $query->where(function ($q) {
            $q->whereNull('wp_status')
                ->orWhere('wp_status', '!=', 'publish');
        });
    }
}
