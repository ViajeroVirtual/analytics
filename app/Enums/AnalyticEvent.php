<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum AnalyticEvent: string implements HasColor, HasLabel
{
    case HomeView = 'home.view';
    case CatalogView = 'catalog.view';
    case CatalogSearch = 'catalog.search';
    case CatalogFilter = 'catalog.filter';
    case ProductView = 'product.view';
    case CartAdd = 'cart.add';
    case CartUpdate = 'cart.update';
    case CartRemove = 'cart.remove';
    case CartView = 'cart.view';
    case CheckoutStart = 'checkout.start';
    case CheckoutFailed = 'checkout.failed';
    case OrderPlaced = 'order.placed';
    case UserRegister = 'user.register';
    case UserLogin = 'user.login';
    case UserLoginFailed = 'user.login_failed';
    case UserLogout = 'user.logout';
    case UserUpdate = 'user.update';
    case UserDelete = 'user.delete';
    case ContactSubmit = 'contact.submit';

    public function label(): string
    {
        return match ($this) {
            self::HomeView => 'Visita a inicio',
            self::CatalogView => 'Visita al catálogo',
            self::CatalogSearch => 'Búsqueda en catálogo',
            self::CatalogFilter => 'Filtro en catálogo',
            self::ProductView => 'Vista de producto',
            self::CartAdd => 'Añadido al carrito',
            self::CartUpdate => 'Cantidad actualizada',
            self::CartRemove => 'Eliminado del carrito',
            self::CartView => 'Vista del carrito',
            self::CheckoutStart => 'Inicio de pago',
            self::CheckoutFailed => 'Pago fallido',
            self::OrderPlaced => 'Compra completada',
            self::UserRegister => 'Registro de usuario',
            self::UserLogin => 'Inicio de sesión',
            self::UserLoginFailed => 'Login fallido',
            self::UserLogout => 'Cierre de sesión',
            self::UserUpdate => 'Datos actualizados',
            self::UserDelete => 'Cuenta borrada',
            self::ContactSubmit => 'Mensaje de contacto',
        };
    }

    public function getLabel(): string
    {
        return $this->label();
    }

    public function getColor(): string
    {
        return match ($this) {
            self::ProductView => 'info',
            self::CartAdd, self::CartUpdate => 'warning',
            self::CheckoutStart => 'primary',
            self::OrderPlaced => 'success',
            self::CheckoutFailed, self::UserLoginFailed, self::CartRemove, self::UserDelete => 'danger',
            default => 'gray',
        };
    }

    /**
     * The ordered steps a product goes through until it is bought.
     *
     * @return list<self>
     */
    public static function purchaseFunnel(): array
    {
        return [
            self::ProductView,
            self::CartAdd,
            self::CheckoutStart,
            self::OrderPlaced,
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        $options = [];

        foreach (self::cases() as $event) {
            $options[$event->value] = $event->label();
        }

        return $options;
    }
}
