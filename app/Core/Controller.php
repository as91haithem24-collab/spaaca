<?php

namespace App\Core;

abstract class Controller
{
    protected function view(string $view, array $data = []): void
    {
        $data['locale'] = Lang::current();
        $data['dir']    = Lang::dir();
        Response::view($view, $data);
    }

    protected function json(array $data, int $status = 200): void
    {
        Response::json($data, $status);
    }
}
