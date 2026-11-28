<?php
$base = __DIR__ . '/';

$folders = [
    'Entity',
    'App/Base/Controller',
    'App/Base/Service',
    'App/Base/Lib',
    'App/Base/DTO'
];

foreach($folders as $f)
{
    foreach (glob($base . "$f/*.php") as $filename)
    {
        require $filename;
    }
}