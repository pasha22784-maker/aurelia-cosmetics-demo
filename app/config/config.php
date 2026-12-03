<?php
/**
 * Application Configuration — Aurelia Botanics
 * Automatically uses MySQL on InfinityFree domains and zero-config SQLite locally / on Render Docker.
 */

$hostName = strtolower($_SERVER['SERVER_NAME'] ?? $_SERVER['HTTP_HOST'] ?? 'localhost');
$isInfinityFree = str_contains($hostName, 'infy.click')
    || str_contains($hostName, 'infinityfreeapp.com')
    || str_contains($hostName, 'epizy.com');

return [
    'brand_name'      => 'Aurelia Botanics',
    'brand_tagline'   => 'Clean Clinical Luxury • Formulated for Indian Skin',
    'brand_email'     => 'care@aureliabotanics.in',
    'brand_phone'     => '+91 98204 51200',
    'seller_legal'    => 'Aurelia Botanics Pvt. Ltd.',
    'seller_gstin'    => '27AABCA9021D1Z5',
    'seller_state'    => 'Maharashtra',
    'seller_address'  => '402, Lotus Corporate Park, Goregaon East, Mumbai - 400063, Maharashtra',

    'db_driver'       => getenv('COSMETIC_DB_DRIVER') ?: ($isInfinityFree ? 'mysql' : 'sqlite'),
    'sqlite_path'     => __DIR__ . '/../../database/cosmetic_demo.sqlite',

    'mysql' => [
        'host'     => getenv('COSMETIC_DB_HOST') ?: 'sql207.infinityfree.com',
        'port'     => getenv('COSMETIC_DB_PORT') ?: '3306',
        'dbname'   => getenv('COSMETIC_DB_NAME') ?: 'if0_43603841_cosmetic',
        'username' => getenv('COSMETIC_DB_USER') ?: 'if0_43603841',
        'password' => getenv('COSMETIC_DB_PASS') ?: '',
        'charset'  => 'utf8mb4',
    ],
];
