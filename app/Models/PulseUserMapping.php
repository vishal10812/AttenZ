<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PulseUserMapping extends Model
{
    protected $table = 'pulse_user_mappings';

    protected $fillable = [
        'asset_user_id',
        'user_id',
        'hostname',
        'status',
        'notes',
    ];

    /**
     * Relationship to the registered AttenZ employee / user.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the mapped User ID for a given Windows asset user string.
     */
    public static function getMappedUserId(string $assetUserId): ?int
    {
        return self::where('asset_user_id', $assetUserId)->whereNotNull('user_id')->value('user_id');
    }

    /**
     * Resolve existing mapping or auto-register & attempt smart matching.
     */
    public static function resolveOrRegister(string $assetUserId, ?string $hostname = null): ?int
    {
        if (empty(trim($assetUserId))) {
            return null;
        }

        $cleanKey = trim($assetUserId);
        $mapping = self::where('asset_user_id', $cleanKey)->first();

        if ($mapping && $mapping->user_id) {
            return $mapping->user_id;
        }

        // If not registered yet, create unmapped entry
        if (!$mapping) {
            $mapping = self::create([
                'asset_user_id' => $cleanKey,
                'hostname'      => $hostname,
                'status'        => 'unmapped',
            ]);
        }

        // Attempt smart auto-matching if unmapped
        $matchedUserId = self::attemptAutoMatch($cleanKey);
        if ($matchedUserId) {
            $mapping->update([
                'user_id' => $matchedUserId,
                'status'  => 'mapped',
                'notes'   => 'Auto-matched by name/email',
            ]);
            return $matchedUserId;
        }

        return null;
    }

    /**
     * Smart heuristics to match a Windows username (e.g. "vishal", "shikhar_shikh") with the users table.
     */
    public static function attemptAutoMatch(string $assetUserId): ?int
    {
        $normalized = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $assetUserId));
        if (empty($normalized)) {
            return null;
        }

        // 1. Direct match on email prefix (e.g. vishal@company.com -> vishal)
        $user = User::whereRaw("LOWER(SUBSTRING_INDEX(email, '@', 1)) = ?", [strtolower($assetUserId)])->first();
        if ($user) return $user->id;

        // 2. Direct match on name (case-insensitive)
        $user = User::whereRaw("LOWER(REPLACE(name, ' ', '')) = ?", [$normalized])->first();
        if ($user) return $user->id;

        // 3. Name starts with or contains
        $user = User::whereRaw("LOWER(name) LIKE ?", ['%' . strtolower($assetUserId) . '%'])->first();
        if ($user) return $user->id;

        return null;
    }

    /**
     * Scan existing telemetry tables and register any unknown asset_user_ids.
     */
    public static function syncFromTelemetryLogs(): int
    {
        $existing = self::pluck('asset_user_id')->toArray();

        $appUsers = PulseAppActivity::select('asset_user_id')->whereNotNull('asset_user_id')->distinct()->pluck('asset_user_id');
        $browserUsers = PulseBrowserActivity::select('asset_user_id')->whereNotNull('asset_user_id')->distinct()->pluck('asset_user_id');
        $screenshotUsers = PulseScreenshot::select('asset_user_id')->whereNotNull('asset_user_id')->distinct()->pluck('asset_user_id');

        $allDiscovered = $appUsers->merge($browserUsers)->merge($screenshotUsers)->unique()->values();

        $syncedCount = 0;
        foreach ($allDiscovered as $rawUser) {
            $rawUser = trim($rawUser);
            if (empty($rawUser) || in_array($rawUser, $existing, true)) {
                continue;
            }

            $matchedId = self::attemptAutoMatch($rawUser);
            self::create([
                'asset_user_id' => $rawUser,
                'user_id'       => $matchedId,
                'status'        => $matchedId ? 'mapped' : 'unmapped',
                'notes'         => $matchedId ? 'Auto-matched on sync' : null,
            ]);

            $existing[] = $rawUser;
            $syncedCount++;
        }

        return $syncedCount;
    }
}
