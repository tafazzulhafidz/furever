<?php

namespace App\Http\Controllers;

use App\Models\Adoption;
use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Midtrans\Config as MidtransConfig;
use Midtrans\Snap;
use Midtrans\Notification;

class ShipmentController extends Controller
{
    // ─────────────────────────────────────────────
    // Konfigurasi Midtrans
    // ─────────────────────────────────────────────
    private function setupMidtrans()
    {
        MidtransConfig::$serverKey    = env('MIDTRANS_SERVER_KEY');
        MidtransConfig::$isProduction = env('MIDTRANS_IS_PRODUCTION', false);
        MidtransConfig::$isSanitized  = true;
        MidtransConfig::$is3ds        = true;
    }

    // ─────────────────────────────────────────────
    // STEP 1: Form alamat pengiriman
    // ─────────────────────────────────────────────
    public function create(Adoption $adoption)
    {
        abort_if($adoption->user_id !== auth()->id(), 403);
        abort_if($adoption->status !== 'approved', 403);

        $existing = Shipment::where('adoption_id', $adoption->id)->first();

        if ($existing) {
            return redirect()->route('shipments.payment', $existing->id);
        }

        return view('shipments.create', compact('adoption'));
    }

    // ─────────────────────────────────────────────
    // STEP 2: Cek ongkir via RajaOngkir
    // Jika RajaOngkir gagal/kosong, pakai fallback dummy
    // ─────────────────────────────────────────────
    public function checkOngkir(Request $request)
    {
        $request->validate([
            'destination' => 'required|string',
            'courier'     => 'required|string',
        ]);

        $destination = (string) $request->destination;
        $courier     = strtolower((string) $request->courier);

        if ($courier === 'j&t') {
            $courier = 'jnt';
        }

        $apiKey = env('RAJAONGKIR_KEY');
        $origin = env('RAJAONGKIR_ORIGIN', '456');

        $rajaOngkirSupported = in_array($courier, ['jne', 'pos', 'tiki']);

        if ($apiKey && $origin && $rajaOngkirSupported) {
            try {
                $response = Http::timeout(15)
                    ->asForm()
                    ->withHeaders([
                        'key' => $apiKey,
                    ])
                    ->post('https://api.rajaongkir.com/starter/cost', [
                        'origin'      => $origin,
                        'destination' => $destination,
                        'weight'      => 1000,
                        'courier'     => $courier,
                    ]);

                $data = $response->json();

                if ($response->ok()) {
                    $costs = $data['rajaongkir']['results'][0]['costs'] ?? [];

                    if (!empty($costs)) {
                        return response()->json([
                            'success' => true,
                            'source'  => 'rajaongkir',
                            'costs'   => $costs,
                        ]);
                    }
                }

                logger()->warning('RajaOngkir kosong atau error', [
                    'status'      => $response->status(),
                    'body'        => $data,
                    'origin'      => $origin,
                    'destination' => $destination,
                    'courier'     => $courier,
                ]);
            } catch (\Exception $e) {
                logger()->warning('RajaOngkir exception', [
                    'message'     => $e->getMessage(),
                    'origin'      => $origin,
                    'destination' => $destination,
                    'courier'     => $courier,
                ]);
            }
        }

        return response()->json([
            'success' => true,
            'source'  => 'fallback',
            'costs'   => $this->fallbackOngkir($courier, $destination),
        ]);
    }

    // ─────────────────────────────────────────────
    // Ongkir dummy untuk fallback testing/demo
    // ─────────────────────────────────────────────
    private function fallbackOngkir(string $courier, string $destination): array
    {
        $jabodetabekIds = [
            '151', '152', '153', '154', '155',
            '455', '456', '457',
            '78', '79', '115',
            '54', '55',
        ];

        $jabarIds = [
            '22', '23', '108', '211', '469'
        ];

        if (in_array($destination, $jabodetabekIds)) {
            $base = 15000;
        } elseif (in_array($destination, $jabarIds)) {
            $base = 22000;
        } else {
            $base = 30000;
        }

        return match ($courier) {
            'jne' => [
                [
                    'service' => 'REG',
                    'description' => 'Layanan Reguler',
                    'cost' => [
                        [
                            'value' => $base,
                            'etd'   => '2-3',
                            'note'  => '',
                        ],
                    ],
                ],
                [
                    'service' => 'YES',
                    'description' => 'Yakin Esok Sampai',
                    'cost' => [
                        [
                            'value' => $base + 12000,
                            'etd'   => '1',
                            'note'  => '',
                        ],
                    ],
                ],
            ],

            'pos' => [
                [
                    'service' => 'POS REGULER',
                    'description' => 'Pos Reguler',
                    'cost' => [
                        [
                            'value' => max($base - 2000, 10000),
                            'etd'   => '3-4',
                            'note'  => '',
                        ],
                    ],
                ],
                [
                    'service' => 'POS KILAT',
                    'description' => 'Pos Kilat Khusus',
                    'cost' => [
                        [
                            'value' => $base + 8000,
                            'etd'   => '2',
                            'note'  => '',
                        ],
                    ],
                ],
            ],

            'tiki' => [
                [
                    'service' => 'REG',
                    'description' => 'Regular Service',
                    'cost' => [
                        [
                            'value' => $base + 1000,
                            'etd'   => '2-3',
                            'note'  => '',
                        ],
                    ],
                ],
                [
                    'service' => 'ONS',
                    'description' => 'Over Night Service',
                    'cost' => [
                        [
                            'value' => $base + 14000,
                            'etd'   => '1',
                            'note'  => '',
                        ],
                    ],
                ],
            ],

            'jnt', 'j&t' => [
                [
                    'service' => 'EZ',
                    'description' => 'J&T Regular',
                    'cost' => [
                        [
                            'value' => $base,
                            'etd'   => '2-3',
                            'note'  => '',
                        ],
                    ],
                ],
                [
                    'service' => 'ECO',
                    'description' => 'J&T Economy',
                    'cost' => [
                        [
                            'value' => max($base - 4000, 10000),
                            'etd'   => '3-5',
                            'note'  => '',
                        ],
                    ],
                ],
            ],

            default => [
                [
                    'service' => 'REG',
                    'description' => 'Layanan Reguler',
                    'cost' => [
                        [
                            'value' => $base,
                            'etd'   => '2-3',
                            'note'  => '',
                        ],
                    ],
                ],
            ],
        };
    }

    // ─────────────────────────────────────────────
    // Search kota RajaOngkir
    // ─────────────────────────────────────────────
    public function searchCity(Request $request)
    {
        try {
            $response = Http::timeout(15)
                ->withHeaders([
                    'key' => env('RAJAONGKIR_KEY'),
                ])
                ->get('https://api.rajaongkir.com/starter/city', [
                    'province' => $request->province ?? '',
                ]);

            if (!$response->ok()) {
                return response()->json([
                    'error' => 'Gagal mengambil data kota',
                    'cities' => [],
                ], 500);
            }

            $cities = $response->json()['rajaongkir']['results'] ?? [];

            if ($request->search) {
                $search = strtolower($request->search);

                $cities = array_filter($cities, function ($city) use ($search) {
                    $cityName = strtolower($city['city_name'] ?? '');
                    $fullName = strtolower(($city['type'] ?? '') . ' ' . ($city['city_name'] ?? ''));

                    return str_contains($cityName, $search) ||
                           str_contains($fullName, $search);
                });
            }

            return response()->json([
                'cities' => array_values($cities),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Gagal mengambil data kota: ' . $e->getMessage(),
                'cities' => [],
            ], 500);
        }
    }

    // ─────────────────────────────────────────────
    // STEP 3: Simpan alamat dan buat transaksi Midtrans
    // ─────────────────────────────────────────────
    public function store(Request $request, Adoption $adoption)
    {
        abort_if($adoption->user_id !== auth()->id(), 403);

        $request->validate([
            'recipient_name'         => 'required|string|max:100',
            'recipient_phone'        => 'required|string|max:20',
            'recipient_address'      => 'required|string',
            'recipient_city_id'      => 'required|string',
            'recipient_city'         => 'required|string',
            'recipient_province'     => 'required|string',
            'courier'                => 'required|string',
            'courier_service'        => 'required|string',
            'courier_service_name'   => 'required|string',
            'shipping_cost'          => 'required|integer|min:0',
            'estimated_days'         => 'required|integer|min:1',
        ]);

        $this->setupMidtrans();

        $orderId = 'FUREVER-' . strtoupper(Str::random(8)) . '-' . time();

        $params = [
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => (int) $request->shipping_cost,
            ],

            'customer_details' => [
                'first_name' => auth()->user()->name,
                'email'      => auth()->user()->email,
                'phone'      => $request->recipient_phone,

                'shipping_address' => [
                    'first_name'   => $request->recipient_name,
                    'phone'        => $request->recipient_phone,
                    'address'      => $request->recipient_address,
                    'city'         => $request->recipient_city,
                    'postal_code'  => $request->recipient_postal_code,
                    'country_code' => 'IDN',
                ],
            ],

            'item_details' => [
                [
                    'id'       => 'ONGKIR-' . $adoption->id,
                    'price'    => (int) $request->shipping_cost,
                    'quantity' => 1,
                    'name'     => 'Ongkos Kirim ' .
                        $adoption->animal->name .
                        ' via ' .
                        strtoupper($request->courier) .
                        ' ' .
                        $request->courier_service,
                ],
            ],

            'enabled_payments' => [
                'bca_va',
                'bni_va',
                'bri_va',
                'mandiri_bill',
                'qris',
            ],

            'expiry' => [
                'duration' => 24,
                'unit'     => 'hours',
            ],

            // ─────────────────────────────────────────────
            // REDIRECT SETELAH BAYAR
            // Finish  = pembayaran selesai
            // Unfinish = user keluar sebelum selesai
            // Error = pembayaran gagal/error
            // ─────────────────────────────────────────────
            'callbacks' => [
                'finish'   => route('user.dashboard'),
                'unfinish' => route('adoptions.history'),
                'error'    => route('adoptions.history'),
            ],
        ];

        try {
            $transaction = Snap::createTransaction($params);
            $snapUrl = $transaction->redirect_url;
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Gagal membuat transaksi Midtrans: ' . $e->getMessage());
        }

        $shipment = Shipment::create([
            'adoption_id'           => $adoption->id,
            'user_id'               => auth()->id(),

            'recipient_name'        => $request->recipient_name,
            'recipient_phone'       => $request->recipient_phone,
            'recipient_address'     => $request->recipient_address,
            'recipient_city'        => $request->recipient_city,
            'recipient_city_id'     => $request->recipient_city_id,
            'recipient_province'    => $request->recipient_province,
            'recipient_postal_code' => $request->recipient_postal_code,

            'courier'               => $request->courier,
            'courier_service'       => $request->courier_service,
            'courier_service_name'  => $request->courier_service_name,
            'weight'                => 1000,
            'shipping_cost'         => (int) $request->shipping_cost,
            'estimated_days'        => (int) $request->estimated_days,

            'midtrans_order_id'     => $orderId,
            'payment_url'           => $snapUrl,
            'payment_expired_at'    => now()->addHours(24),

            'status'                => 'waiting_payment',
            'payment_status'        => 'pending',
        ]);

        return redirect()->route('shipments.payment', $shipment->id);
    }

    // ─────────────────────────────────────────────
    // STEP 4: Halaman pembayaran
    // ─────────────────────────────────────────────
    public function payment(Shipment $shipment)
    {
        abort_if($shipment->user_id !== auth()->id(), 403);

        $shipment->load('adoption.animal');

        return view('shipments.payment', compact('shipment'));
    }

    // ─────────────────────────────────────────────
    // Midtrans Webhook / Notification
    // ─────────────────────────────────────────────
    public function notification(Request $request)
    {
        $this->setupMidtrans();

        try {
            $notif = new Notification();
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 500);
        }

        $orderId           = $notif->order_id;
        $transactionStatus = $notif->transaction_status;
        $fraudStatus       = $notif->fraud_status ?? 'accept';

        $shipment = Shipment::where('midtrans_order_id', $orderId)->first();

        if (!$shipment) {
            return response()->json([
                'error' => 'Shipment not found',
            ], 404);
        }

        if ($transactionStatus === 'capture') {
            $paymentStatus = $fraudStatus === 'accept' ? 'paid' : 'failed';
        } elseif ($transactionStatus === 'settlement') {
            $paymentStatus = 'paid';
        } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
            $paymentStatus = $transactionStatus === 'expire' ? 'expired' : 'failed';
        } elseif ($transactionStatus === 'pending') {
            $paymentStatus = 'pending';
        } else {
            $paymentStatus = 'pending';
        }

        $shipment->update([
            'payment_status'          => $paymentStatus,
            'midtrans_transaction_id' => $notif->transaction_id ?? null,
            'status'                  => $paymentStatus === 'paid' ? 'paid' : $shipment->status,
            'paid_at'                 => $paymentStatus === 'paid' ? now() : $shipment->paid_at,
        ]);

        return response()->json([
            'success' => true,
        ]);
    }

    // ─────────────────────────────────────────────
    // Cek status pembayaran
    // ─────────────────────────────────────────────
    public function checkStatus(Shipment $shipment)
    {
        abort_if($shipment->user_id !== auth()->id(), 403);

        $this->setupMidtrans();

        try {
            $status = \Midtrans\Transaction::status($shipment->midtrans_order_id);

            $transactionStatus = $status->transaction_status;
            $fraudStatus       = $status->fraud_status ?? 'accept';

            if ($transactionStatus === 'capture') {
                $paymentStatus = $fraudStatus === 'accept' ? 'paid' : 'failed';
            } elseif ($transactionStatus === 'settlement') {
                $paymentStatus = 'paid';
            } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
                $paymentStatus = $transactionStatus === 'expire' ? 'expired' : 'failed';
            } else {
                $paymentStatus = 'pending';
            }

            if ($paymentStatus === 'paid' && $shipment->payment_status !== 'paid') {
                $shipment->update([
                    'payment_status'          => 'paid',
                    'midtrans_transaction_id' => $status->transaction_id ?? null,
                    'status'                  => 'paid',
                    'paid_at'                 => now(),
                ]);
            }
        } catch (\Exception $e) {
            // Kalau gagal cek ke Midtrans, tetap pakai status dari database.
        }

        $fresh = $shipment->fresh();

        return response()->json([
            'payment_status' => $fresh->payment_status,
            'status'         => $fresh->status,
        ]);
    }
}