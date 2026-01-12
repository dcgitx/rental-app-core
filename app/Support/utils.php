<?php

if (! function_exists('public_url')) {
    function public_url(string $path = ''): string
    {
        return rtrim(config('app.public_url'), '/').'/'.ltrim($path, '/');
    }
}
