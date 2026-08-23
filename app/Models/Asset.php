<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Asset extends Model
{
    use HasFactory;

    protected $fillable = [
        'asset_code', 'serial_number', 'nama', 'brand', 'tipe', 'spek',
        'status', 'qr_code_token', 'dokumen', 'employee_id',
    ];

    protected static function booted()
    {
        static::creating(function (Asset $asset) {
            // auto-generate qr_code_token
            if (empty($asset->qr_code_token)) {
                $asset->qr_code_token = (string) Str::uuid();
            }

            // auto-generate asset_code, ex: AST-0001, AST-0002, dst
            if (empty($asset->asset_code)) {
                $lastId = (self::max('id') ?? 0) + 1;
                $asset->asset_code = 'AST-' . str_pad($lastId, 4, '0', STR_PAD_LEFT);
            }
        });
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    // URL publik untuk QR code, contoh: https://asset.mydomain.com/a/{token}
    public function getQrUrlAttribute(): string
    {
        return url('/a/' . $this->qr_code_token);
    }
}
