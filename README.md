## VANGUARDA ACADÉMICA

Estado final do projeto
Todas as mudanças que discutimos ao longo da conversa estão implementadas:

Tema	Estado
dd() removidos, Usuario consolidado, debug	✓
FormRequests, Policies, Service, Auth trait	✓
N+1 corrigidos, emails em queue, soft deletes, índices	✓
Rate limiting, validação reforçada PDF, timezone Africa/Luanda	✓
Enum StatusArtigo limpo, máquina de estados coerente	✓
Cálculo único de nota, gate revisão externa obrigatória	✓
Notificações ao autor + coautores em todos os pontos	✓
Anonimato peer review nas views de revisor	✓
Estado Publicado + método publicar() + botão	✓
Resubmissão invalida avaliação anterior (current=false)	✓
Coautores como entidade + form dinâmico Alpine	✓
Múltiplos revisores via pivot artigo_revisor	✓
Convite ao revisor (aceitar/recusar/conflito)	✓
Carta de decisão (parecer_editor)	✓
Conflito de interesses (alerta automático)	✓
A fazer da sua parte
php artisan migrate — aplica todas as migrations novas (4 ao todo: melhoria, current, coautores, artigo_revisor, parecer_editor)
npm run dev — para Alpine.js ficar disponível na view de submissão
Drop manual da tabela usuarios se ainda existe na BD: php artisan tinker → Schema::dropIfExists('usuarios')
Em produção: APP_DEBUG=false, APP_ENV=production, queue worker em supervisor (php artisan queue:work)
Decisão futura: quando confirmar que nada usa as colunas legacy artigos.revisor_id, artigos.revisor_externo_id e artigos.coautores (text), criar migration que as elimina — a fonte de verdade agora é a pivot e a relação coautores.
Diga se há algum fluxo concreto que queira testar ou alguma view extra para ajustar.