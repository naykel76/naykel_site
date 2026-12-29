<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Naykel\Gotime\Casts\MoneyCast;
use Naykel\Gotime\Traits\HasFormattedDates;

class Widget extends Model
{
    use HasFactory, HasFormattedDates;

    /**
     * A list of widget departments for categorisation. This is for demo
     * purposes to use in filtering and selection. In a real app, this would
     * likely be a separate table with relationships.
     */
    public const DEPARTMENTS = [
        'GAD' => 'Gadgets',
        'WID' => 'Widgets',
        'DOO' => 'Doohickeys',
        'WHA' => 'Whatsits',
        'THI' => 'Thingamajigs',
    ];

    public const STATUS = [
        'pending' => 'Pending',
        'active' => 'Active',
        'archived' => 'Archived',
    ];

    /**
     * Guarded is used here to keep this test model short. Typically use
     * fillable, so only the listed fields can be mass assigned.
     */
    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
        'position' => 'integer',
        'price' => MoneyCast::class,
        'extra_data' => 'array',
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
        'expired_at' => 'datetime',
        'published_at' => 'datetime',
        'released_at' => 'datetime',
    ];

    // ======================================================================
    // -- Accessors & Mutators --
    // ======================================================================

    // ======================================================================
    // -- Relationships --
    // ======================================================================

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    // ======================================================================
    // -- Statuses --
    // ======================================================================

    // ======================================================================
    // -- Query Scopes --
    // ======================================================================

    // ======================================================================
    // -- Methods --
    // ======================================================================
}
