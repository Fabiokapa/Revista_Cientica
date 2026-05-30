<?php

namespace App\Console\Commands;

use App\Models\Artigo;
use App\Models\MetricaDiaria;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CapturarMetricasDiarias extends Command
{
    protected $signature = 'metricas:capturar {--data= : Data específica (YYYY-MM-DD); por omissão usa hoje}';

    protected $description = 'Regista um snapshot diário de acessos, downloads, citações e artigos publicados.';

    public function handle(): int
    {
        $data = $this->option('data')
            ? Carbon::parse($this->option('data'))->toDateString()
            : Carbon::now()->toDateString();

        $snapshot = [
            'total_acessos'            => (int) Artigo::sum('acessos'),
            'total_downloads'          => (int) Artigo::sum('downloads'),
            'total_citacoes'           => (int) Artigo::sum('citacoes'),
            'total_artigos_publicados' => Artigo::whereIn('status', ['Aceito', 'Publicado'])->count(),
        ];

        MetricaDiaria::updateOrCreate(['data' => $data], $snapshot);

        $this->info("Snapshot {$data}: " . json_encode($snapshot));

        return self::SUCCESS;
    }
}
