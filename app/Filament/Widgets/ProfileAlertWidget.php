<?php

namespace App\Filament\Widgets;

use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;
use Filament\Facades\Filament;
use Filament\Widgets\Widget;

class ProfileAlertWidget extends Widget
{
    use HasWidgetShield;

    protected string $view = 'filament.widgets.profile-alert-widget';

    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return (empty($user->national_id) || empty($user->mobile_phone_1));
    }
}
