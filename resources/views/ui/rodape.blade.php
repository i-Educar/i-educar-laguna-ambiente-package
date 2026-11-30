{{--
  Rodapé — versão do ecossistema + i-Educar + i-Diário + stack + cooperação.
  Variáveis opcionais: $moduloRodape, $versaoApp, $stackVersoes
--}}
@php
    $moduloRodape = $moduloRodape ?? ($identidade['nome'] ?? 'Laguna');
    $stack = $stackVersoes
        ?? (class_exists(\iEducar\Packages\BuritiLagunaAmbiente\Support\EcossistemaVersao::class)
            ? \iEducar\Packages\BuritiLagunaAmbiente\Support\EcossistemaVersao::resumo()
            : null);
    $versaoApp = $versaoApp
        ?? ($stack['ieducar'] ?? null)
        ?? (string) (config('app.version') ?? '2.12');
    $ecoVersao = $stack['ecossistema'] ?? (string) config('ecossistema.versao', '3.0');
    $ecoNome = $stack['nome'] ?? (string) config('ecossistema.nome', 'ECO');
    $idiario = $stack['idiario'] ?? null;
    $ano = date('Y');
@endphp
<footer class="rodape-coop-buriti" aria-label="Versões do sistema e créditos">
    <span class="versoes">
        <span class="chip-versao chip-eco" title="Linha de produto SGE / Laguna">
            <strong>{{ $ecoNome }}</strong> {{ $ecoVersao }}
        </span>
        <span class="sep">·</span>
        <span class="chip-versao" title="Núcleo i-Educar">i-Educar {{ $versaoApp }}</span>
        @if(!empty($idiario))
            <span class="sep">·</span>
            <span class="chip-versao" title="Portal do professor (i-Diário)">i-Diário {{ $idiario }}</span>
        @endif
        @if(!empty($stack['php']))
            <span class="sep">·</span>
            <span class="chip-versao" title="Runtime PHP">PHP {{ $stack['php'] }}</span>
        @endif
        @if(!empty($stack['laravel']))
            <span class="sep">·</span>
            <span class="chip-versao" title="Framework Laravel">Laravel {{ $stack['laravel'] }}</span>
        @endif
        @if(!empty($stack['postgresql']))
            <span class="sep">·</span>
            <span class="chip-versao" title="Banco de dados">PostgreSQL {{ $stack['postgresql'] }}</span>
        @endif
        @if(!empty($stack['nginx']))
            <span class="sep">·</span>
            <span class="chip-versao" title="Servidor web">NGINX {{ $stack['nginx'] }}</span>
        @endif
        <span class="sep">·</span>
        <span class="chip-versao">{{ $moduloRodape }}</span>
        <span class="sep">·</span>
        <span class="chip-versao">{{ $ano }}</span>
    </span>
    <span>
        Cooperação
        <a href="https://buriti.dev.br/public/" target="_blank" rel="noopener">Buriti</a>
        <span class="sep">·</span>
        <a href="https://librecode.coop/" target="_blank" rel="noopener">LibreCode</a>
    </span>
</footer>
{{-- Ponte: host deploy do monorepo está sem secrets; garante ECO no kicker suspenso. --}}
@once
<script>
(function () {
    var label = @json(
        class_exists(\iEducar\Packages\BuritiLagunaAmbiente\Support\EcossistemaVersao::class)
            ? \iEducar\Packages\BuritiLagunaAmbiente\Support\EcossistemaVersao::rotuloEcossistemaCurto()
            : ('ECO '.(string) config('ecossistema.versao', '3.0'))
    );
    var el = document.querySelector('.rodape-operacao-kicker');
    if (!el || !label) return;
    el.innerHTML = '<i class="fa fa-cube" aria-hidden="true"></i> ' + label;
    el.setAttribute('title', 'Versão do ecossistema SGE — ' + label);
    var aside = el.closest('.rodape-operacao');
    if (aside) {
        aside.setAttribute('aria-label', label + ' — acesso e indicadores');
        aside.setAttribute('data-eco-kicker', label);
    }
})();
</script>
@endonce
