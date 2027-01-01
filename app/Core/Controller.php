<?php

declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    public function __construct(protected readonly Request $request)
    {
    }

    protected function view(string $name, array $data = [], string $layout = 'app', int $status = 200): void
    {
        View::render($name, $data, $layout, $status);
    }

    protected function redirect(string $path, ?string $success = null): never
    {
        if ($success !== null) {
            Session::flash('success', $success);
        }

        Response::redirect($path);
    }
}
