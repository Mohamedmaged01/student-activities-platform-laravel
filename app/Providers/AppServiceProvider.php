<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // @icon('search', 'w-5 h-5') — inline lucide SVG (replaces lucide-react components).
        Blade::directive('icon', fn (string $expression) => "<?php echo \\App\\Support\\Icon::svg({$expression}); ?>");

        // @motion(['y' => 20, 'duration' => 0.6]) — framer-motion initial state + data-motion attribute.
        Blade::directive('motion', fn (string $expression) => "<?php echo \\App\\Support\\Motion::attrs({$expression}); ?>");
    }
}
