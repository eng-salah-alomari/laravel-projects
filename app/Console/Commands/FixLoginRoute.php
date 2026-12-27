<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class FixLoginRoute extends Command
{
    protected $signature = 'app:fix-login-route';
    protected $description = 'Ensure guest redirects go to dashboard.login and fallback login route exists';

    public function handle(): int
    {
        $appFile = base_path('bootstrap/app.php');
        if (file_exists($appFile)) {
            $content = file_get_contents($appFile);
            if (!str_contains($content, 'redirectGuestsTo')) {
                $updated = preg_replace(
                    '/->withMiddleware\(function\s*\(Middleware\s+\$middleware\)\s*\{/',
                    "->withMiddleware(function (Middleware \$middleware) {\n        \$middleware->redirectGuestsTo(fn () => route('dashboard.login'));",
                    $content,
                    1
                );
                if ($updated && $updated !== $content) {
                    file_put_contents($appFile, $updated);
                }
            }
        }

        $routesFile = base_path('routes/web.php');
        if (file_exists($routesFile)) {
            $routes = file_get_contents($routesFile);
            if (!str_contains($routes, "->name('login')")) {
                $routes .= "\nRoute::get('/login', fn () => redirect()->route('dashboard.login'))->name('login');\n";
                file_put_contents($routesFile, $routes);
            }
        }

        $this->info('FIXED_LOGIN_ROUTE');
        return self::SUCCESS;
    }
}