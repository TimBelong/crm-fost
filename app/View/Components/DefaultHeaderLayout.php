<?php

declare(strict_types=1);

namespace App\View\Components;

use Illuminate\View\Component;

class DefaultHeaderLayout extends Component
{
    public function __construct()
    {
        app()->make(\App\Core\Bootstrap\BootstrapDefault::class)->init();
    }

    public function render()
    {
        return view(config('settings.KT_THEME_LAYOUT_DIR').'._default_header_layout');
    }
} 