<?php

namespace iEducar\Packages\BuritiLagunaAmbiente\Support;

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * Recurso de versão do ecossistema + stack (PHP, Laravel, PostgreSQL, NGINX).
 * Fonte única para o rodapé buriti-ui e para a Apps-API.
 */
final class EcossistemaVersao
{
    /**
     * @return array{
     *   ecossistema: string,
     *   nome: string,
     *   codinome: string,
     *   lancado_em: string,
     *   ieducar: string,
     *   idiario: ?string,
     *   php: string,
     *   laravel: string,
     *   postgresql: ?string,
     *   nginx: ?string,
     *   itens: list<array{chave:string,rotulo:string,valor:string}>
     * }
     */
    public static function resumo(): array
    {
        $eco = (string) config('ecossistema.versao', '3.0');
        $nome = (string) config('ecossistema.nome', 'Ecossistema');
        $codinome = (string) config('ecossistema.codinome', 'Laguna');
        $lancado = (string) config('ecossistema.lancado_em', '');
        $ieducar = self::versaoIeducar();
        $idiario = self::versaoIdiario();
        $php = self::versaoPhp();
        $laravel = self::versaoLaravel();
        $pg = self::versaoPostgresql();
        $nginx = self::versaoNginx();

        $itens = [
            ['chave' => 'ecossistema', 'rotulo' => $nome, 'valor' => $eco],
            ['chave' => 'ieducar', 'rotulo' => 'i-Educar', 'valor' => $ieducar],
        ];
        if ($idiario !== null && $idiario !== '') {
            $itens[] = ['chave' => 'idiario', 'rotulo' => 'i-Diário', 'valor' => $idiario];
        }
        $itens[] = ['chave' => 'php', 'rotulo' => 'PHP', 'valor' => $php];
        $itens[] = ['chave' => 'laravel', 'rotulo' => 'Laravel', 'valor' => $laravel];
        if ($pg !== null && $pg !== '') {
            $itens[] = ['chave' => 'postgresql', 'rotulo' => 'PostgreSQL', 'valor' => $pg];
        }
        if ($nginx !== null && $nginx !== '') {
            $itens[] = ['chave' => 'nginx', 'rotulo' => 'NGINX', 'valor' => $nginx];
        }

        return [
            'ecossistema' => $eco,
            'nome' => $nome,
            'codinome' => $codinome,
            'lancado_em' => $lancado,
            'ieducar' => $ieducar,
            'idiario' => $idiario,
            'php' => $php,
            'laravel' => $laravel,
            'postgresql' => $pg,
            'nginx' => $nginx,
            'itens' => $itens,
        ];
    }

    public static function versaoEcossistema(): string
    {
        return (string) config('ecossistema.versao', '3.0');
    }

    public static function rotuloEcossistemaCurto(): string
    {
        $nome = (string) config('ecossistema.nome', 'Ecossistema');
        $ver = self::versaoEcossistema();

        return trim($nome.' '.$ver);
    }

    public static function versaoIdiario(): ?string
    {
        $cfg = config('ecossistema.idiario_versao');
        if (is_string($cfg) && trim($cfg) !== '') {
            return ltrim(trim($cfg), 'v');
        }

        $ttl = max(30, (int) config('ecossistema.cache_segundos', 300));
        try {
            return Cache::remember('ecossistema.stack.idiario', $ttl, static function (): ?string {
                foreach ([
                    base_path('../i-diario'),
                    base_path('i-diario'),
                    dirname(base_path()).'/i-diario',
                ] as $root) {
                    if (! is_dir($root)) {
                        continue;
                    }
                    $versionFile = $root.'/VERSION';
                    if (is_file($versionFile)) {
                        $v = trim((string) file_get_contents($versionFile));
                        if ($v !== '') {
                            return ltrim($v, 'v');
                        }
                    }
                    $pkg = $root.'/package.json';
                    if (is_file($pkg)) {
                        $json = json_decode((string) file_get_contents($pkg), true);
                        if (is_array($json) && ! empty($json['version'])) {
                            return ltrim((string) $json['version'], 'v');
                        }
                    }
                    // Tag mais recente no clone local (se houver)
                    $tagsDir = $root.'/.git/refs/tags';
                    if (is_dir($tagsDir)) {
                        $tags = array_values(array_filter(scandir($tagsDir) ?: [], static fn ($t): bool => is_string($t) && $t !== '.' && $t !== '..'));
                        if ($tags !== []) {
                            usort($tags, 'version_compare');
                            $last = (string) end($tags);

                            return ltrim($last, 'v');
                        }
                    }
                }

                // Última release pública conhecida da linha Portabilis (fallback estável).
                return '1.5.0';
            });
        } catch (Throwable) {
            return '1.5.0';
        }
    }

    public static function versaoIeducar(): string
    {
        $cfg = config('app.version');
        if (is_string($cfg) && $cfg !== '') {
            return $cfg;
        }
        try {
            if (class_exists(\Composer\InstalledVersions::class)
                && \Composer\InstalledVersions::isInstalled('portabilis/ieducar')) {
                $v = \Composer\InstalledVersions::getPrettyVersion('portabilis/ieducar');
                if (is_string($v) && $v !== '') {
                    return ltrim($v, 'v');
                }
            }
        } catch (Throwable) {
        }

        $composer = base_path('composer.json');
        if (is_file($composer)) {
            $json = json_decode((string) file_get_contents($composer), true);
            if (is_array($json) && ! empty($json['version'])) {
                return (string) $json['version'];
            }
        }

        return '2.12';
    }

    public static function versaoPhp(): string
    {
        return PHP_MAJOR_VERSION.'.'.PHP_MINOR_VERSION.'.'.PHP_RELEASE_VERSION;
    }

    public static function versaoLaravel(): string
    {
        return Application::VERSION;
    }

    public static function versaoPostgresql(): ?string
    {
        $ttl = max(30, (int) config('ecossistema.cache_segundos', 300));

        try {
            return Cache::remember('ecossistema.stack.postgresql', $ttl, static function (): ?string {
                try {
                    $row = DB::selectOne('select version() as v');
                    $raw = is_object($row) ? (string) ($row->v ?? '') : '';
                    if ($raw === '') {
                        return null;
                    }
                    if (preg_match('/PostgreSQL\s+([0-9]+(?:\.[0-9]+)*)/i', $raw, $m)) {
                        return $m[1];
                    }

                    return mb_substr($raw, 0, 24);
                } catch (Throwable) {
                    return null;
                }
            });
        } catch (Throwable) {
            return null;
        }
    }

    public static function versaoNginx(): ?string
    {
        $ttl = max(30, (int) config('ecossistema.cache_segundos', 300));

        try {
            return Cache::remember('ecossistema.stack.nginx', $ttl, static function (): ?string {
                $server = (string) ($_SERVER['SERVER_SOFTWARE'] ?? '');
                if ($server !== '' && preg_match('/nginx\/([0-9]+(?:\.[0-9]+)*)/i', $server, $m)) {
                    return $m[1];
                }

                // Via proxy / gateway
                foreach (['HTTP_VIA', 'HTTP_X_POWERED_BY', 'HTTP_SERVER'] as $h) {
                    $val = (string) ($_SERVER[$h] ?? '');
                    if ($val !== '' && preg_match('/nginx\/([0-9]+(?:\.[0-9]+)*)/i', $val, $m)) {
                        return $m[1];
                    }
                }

                // Binário no PATH (container nginx separado → costuma falhar no FPM)
                try {
                    $out = [];
                    $code = 0;
                    @exec('nginx -v 2>&1', $out, $code);
                    $line = implode(' ', $out);
                    if ($line !== '' && preg_match('/nginx\/([0-9]+(?:\.[0-9]+)*)/i', $line, $m)) {
                        return $m[1];
                    }
                } catch (Throwable) {
                }

                return null;
            });
        } catch (Throwable) {
            return null;
        }
    }
}
