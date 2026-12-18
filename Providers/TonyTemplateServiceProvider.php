<?php

namespace Templates\Tony\Providers;

use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class TonyTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Tony';

    protected string $moduleNameLower = 'tony';

    public function boot(): void
    {
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
