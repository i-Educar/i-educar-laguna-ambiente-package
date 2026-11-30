<?php

/**
 * Versão de lançamento do ecossistema SGE (Laguna + módulos Buriti + Apps).
 * Exibida no rodapé ao lado das versões de runtime (PHP, Laravel, PostgreSQL, NGINX).
 */
return [
    /** Semver do ecossistema municipal (produto integrado). */
    'versao' => env('ECOSSISTEMA_VERSAO', '3.0'),

    /** Nome curto no rodapé / kicker (ex.: ECO 3.0). */
    'nome' => env('ECOSSISTEMA_NOME', 'ECO'),

    /** Código do lançamento (changelog / release notes). */
    'codinome' => env('ECOSSISTEMA_CODINOME', 'Laguna'),

    /** Data de lançamento desta linha (ISO). */
    'lancado_em' => env('ECOSSISTEMA_LANCADO_EM', '2026-11-30'),

    /**
     * Versão do i-Diário exibida no rodapé (após i-Educar).
     * Preferir IDIARIO_VERSION no .env; senão tenta checkout local / fallback modelo 2.12.x.
     */
    'idiario_versao' => env('IDIARIO_VERSION'),

    /**
     * Cache em segundos das versões de runtime (PostgreSQL/NGINX/i-Diário).
     * PHP/Laravel são baratos; PG/NGINX podem exigir consulta.
     */
    'cache_segundos' => (int) env('ECOSSISTEMA_STACK_CACHE', 300),
];
