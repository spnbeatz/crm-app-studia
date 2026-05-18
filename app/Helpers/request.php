<?php

function isGet(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'GET';
}

function isPost(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

