<?php

namespace App\Services;

use App\Models\Program;
use App\Models\User;

class ProgramPaymentService
{
    public const STATUS_GUEST = 'guest';
    public const STATUS_UNREGISTERED = 'unregistered';
    public const STATUS_PENDING = 'pending';
    public const STATUS_PAID = 'paid';
    public const STATUS_FREE = 'free';
    public const STATUS_FULL = 'full';
    public const STATUS_CLOSED = 'closed';

    /**
     * Determine current registration/payment state from actual backend data.
     * Future payment gateway integration will query program_registrations / transactions here.
     */
    public function resolveRegistrationStatus(Program $program, ?User $user): string
    {
        if (! $program->isRegistrationOpen()) {
            return self::STATUS_CLOSED;
        }

        if ($program->isQuotaFull()) {
            return self::STATUS_FULL;
        }

        if ($user === null) {
            return self::STATUS_GUEST;
        }

        if ($program->isFree()) {
            return self::STATUS_FREE;
        }

        return self::STATUS_UNREGISTERED;
    }

    /**
     * Compute authoritative payment summary on the backend (never trust client totals).
     */
    public function buildPaymentSummary(Program $program): array
    {
        $basePrice = max(0, (int) ($program->price ?? 0));
        $additionalFee = 0;
        $totalAmount = $basePrice + $additionalFee;

        return [
            'program_name' => $program->title,
            'base_price' => $basePrice,
            'formatted_base_price' => $this->formatCurrency($basePrice),
            'additional_fee' => $additionalFee,
            'formatted_additional_fee' => $additionalFee > 0 ? $this->formatCurrency($additionalFee) : null,
            'total_amount' => $totalAmount,
            'formatted_total' => $this->formatCurrency($totalAmount),
        ];
    }

    /**
     * Placeholder for future payment gateway transaction creation.
     * Does NOT simulate payment success or mark registration as paid.
     */
    public function initiateCheckoutPlaceholder(Program $program, User $user): array
    {
        $status = $this->resolveRegistrationStatus($program, $user);

        if ($status === self::STATUS_CLOSED) {
            return [
                'ok' => false,
                'message' => 'Pendaftaran untuk program ini saat ini telah ditutup.',
            ];
        }

        if ($status === self::STATUS_FULL) {
            return [
                'ok' => false,
                'message' => 'Kuota peserta untuk program ini sudah penuh.',
            ];
        }

        if ($status === self::STATUS_FREE) {
            return [
                'ok' => true,
                'message' => 'Pendaftaran program gratis akan aktif setelah modul pendaftaran peserta dihubungkan.',
            ];
        }

        return [
            'ok' => true,
            'message' => 'Pembayaran online akan tersedia setelah integrasi payment gateway selesai.',
        ];
    }

    private function formatCurrency(int $amount): string
    {
        return $amount <= 0 ? 'GRATIS' : 'Rp ' . number_format($amount, 0, ',', '.');
    }
}
