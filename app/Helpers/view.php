<?php

function view(string $name, array $data = []): void {
    extract($data);
    include __DIR__ . "/../Views/{$name}.php";
}