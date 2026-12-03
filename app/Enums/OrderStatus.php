<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum OrderStatus: string implements HasColor, HasLabel
{
    case Pending = 'pending';
    case Processing = 'processing';
    case Shipped = 'shipped';
    case Delivered = 'delivered';
    case Cancelled = 'cancelled';

    /**
     * Human readable label shown to customers and in the admin panel.
     */
    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pendiente',
            self::Processing => 'Preparando',
            self::Shipped => 'Enviado',
            self::Delivered => 'Entregado',
            self::Cancelled => 'Cancelado',
        };
    }

    public function getLabel(): string
    {
        return $this->label();
    }

    public function getColor(): string
    {
        return $this->color();
    }

    /**
     * Filament color name for the status badge.
     */
    public function color(): string
    {
        return match ($this) {
            self::Pending => 'gray',
            self::Processing => 'warning',
            self::Shipped => 'info',
            self::Delivered => 'success',
            self::Cancelled => 'danger',
        };
    }

    /**
     * Font Awesome icon used on the storefront.
     */
    public function icon(): string
    {
        return match ($this) {
            self::Pending => 'fa-hourglass-half',
            self::Processing => 'fa-box',
            self::Shipped => 'fa-truck-fast',
            self::Delivered => 'fa-circle-check',
            self::Cancelled => 'fa-ban',
        };
    }

    /**
     * Position of the status in the shipping timeline (cancelled is outside the timeline).
     */
    public function step(): int
    {
        return match ($this) {
            self::Pending => 1,
            self::Processing => 2,
            self::Shipped => 3,
            self::Delivered => 4,
            self::Cancelled => 0,
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        $options = [];

        foreach (self::cases() as $status) {
            $options[$status->value] = $status->label();
        }

        return $options;
    }
}
