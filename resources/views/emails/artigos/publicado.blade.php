<h1>Olá {{ $nomeAutor }},</h1>
<p>Temos o prazer de informar que o seu artigo <strong>"{{ $tituloArtigo }}"</strong> foi publicado na Vanguarda Académica.</p>
@if($artigo->edicao)
    <p>Edição: Volume {{ $artigo->edicao->volume }} · Número {{ $artigo->edicao->numero }} ({{ $artigo->edicao->ano }})</p>
@endif
<p>Parabéns pela contribuição!</p>
