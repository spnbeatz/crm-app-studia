<?php

// funkcja pomocnicza do przekierowań stron
function redirect(string $path): void
{
    header('Location: /' . $path);
    exit;
}
