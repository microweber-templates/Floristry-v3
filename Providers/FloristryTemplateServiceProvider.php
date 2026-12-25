<?php

namespace Templates\Floristry\Providers;

use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class FloristryTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Floristry';

    protected string $moduleNameLower = 'floristry';

    public function boot(): void
    {
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
