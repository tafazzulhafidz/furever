<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    use HasFactory;

    protected $fillable = [
        'adoption_id', 'user_id',
        'recipient_name', 'recipient_phone', 'recipient_address',
        'recipient_city', 'recipient_city_id', 'recipient_province',
        'recipient_postal_code',
        'courier', 'courier_service', 'courier_service_name',
        'weight', 'shipping_cost', 'estimated_days',
        'payment_method', 'payment_status',
        'midtrans_order_id', 'midtrans_transaction_id',
        'payment_url', 'va_number', 'qr_url',
        'paid_at', 'payment_expired_at',
        'status', 'tracking_number', 'notes',
    ];

    protected $casts = [
        'paid_at'            => 'datetime',
        'payment_expired_at' => 'datetime',
        'shipping_cost'      => 'integer',
        'estimated_days'     => 'integer',
        'weight'             => 'integer',
    ];

    public function adoption() { return $this->belongsTo(Adoption::class); }
    public function user()     { return $this->belongsTo(User::class); }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'waiting_payment' => 'Menunggu Pembayaran',
            'paid'            => 'Dibayar',
            'processing'      => 'Diproses',
            'shipped'         => 'Dikirim',
            'delivered'       => 'Diterima',
            default           => ucfirst($this->status),
        };
    }

    public function getPaymentStatusLabelAttribute(): string
    {
        return match($this->payment_status) {
            'pending'  => 'Menunggu',
            'paid'     => 'Lunas',
            'failed'   => 'Gagal',
            'expired'  => 'Kedaluwarsa',
            default    => ucfirst($this->payment_status),
        };
    }
}