<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Http\Request;
use Throwable;

class Exception extends Model
{
    use HasFactory;

    protected $table = 'exceptions';

    protected $fillable = [
        'exception_class',
        'message',
        'code',
        'file',
        'line',
        'trace',
        'url',
        'method',
        'ip_address',
        'user_agent',
        'user_id',
        'session_id',
        'payload',
        'level',
        'is_resolved',
        'resolved_at',
        'created_at',
        'updated_at',
    ];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'is_resolved' => 'boolean',
            'resolved_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function markResolved(): void
    {
        $this->update([
            'is_resolved' => true,
            'resolved_at' => now(),
        ]);
    }

    public static function recordFromThrowable(Throwable $e, ?Request $request = null, string $level = 'error'): ?self
    {
        try {
            $req = $request ?? (app()->bound('request') ? request() : null);

            $payload = null;
            if ($req) {
                $payload = collect($req->except([
                    'password',
                    'password_confirmation',
                    'current_password',
                    '_token',
                ]))->take(30)->toArray();
            }

            return self::create([
                'exception_class' => get_class($e),
                'message' => mb_substr($e->getMessage() ?: 'Sin mensaje', 0, 2000),
                'code' => (string) $e->getCode(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => mb_substr($e->getTraceAsString(), 0, 10000),
                'url' => $req?->fullUrl(),
                'method' => $req?->method(),
                'ip_address' => $req?->ip(),
                'user_agent' => $req?->userAgent(),
                'user_id' => auth()->id(),
                'session_id' => $req && $req->hasSession() ? $req->session()->getId() : null,
                'payload' => $payload ?: null,
                'level' => $level,
                'is_resolved' => false,
            ]);
        } catch (Throwable) {
            return null;
        }
    }
}
