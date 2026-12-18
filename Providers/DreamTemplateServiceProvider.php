<?php

namespace Templates\Dream\Providers;

use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class DreamTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Dream';

    protected string $moduleNameLower = 'dream';

    public function boot(): void
    {
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
