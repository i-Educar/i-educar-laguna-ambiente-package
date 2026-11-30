@php
    $ecoKicker = class_exists(\iEducar\Packages\BuritiLagunaAmbiente\Support\EcossistemaVersao::class)
        ? \iEducar\Packages\BuritiLagunaAmbiente\Support\EcossistemaVersao::rotuloEcossistemaCurto()
        : ('ECO '.(string) config('ecossistema.versao', '3.0'));
@endphp
<span class="rodape-operacao-kicker" title="Versão do ecossistema SGE — {{ $ecoKicker }}">
    <i class="fa fa-cube" aria-hidden="true"></i> {{ $ecoKicker }}
</span>
