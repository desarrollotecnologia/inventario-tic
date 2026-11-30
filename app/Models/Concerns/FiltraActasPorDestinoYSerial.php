<?php

namespace App\Models\Concerns;

use App\Support\TextoInventario;
use Illuminate\Database\Eloquent\Builder;

trait FiltraActasPorDestinoYSerial
{
    /**
     * Filtra por destino y por serial de cualquiera de los equipos del acta.
     *
     * @param  Builder<static>  $query
     * @param  array{destino?: string|null, serial?: string|null}  $filtros
     * @return Builder<static>
     */
    public function scopeFiltrar(Builder $query, array $filtros): Builder
    {
        if (filled($filtros['destino'] ?? null)) {
            $query->whereRaw('UPPER(destino) LIKE ?', [TextoInventario::like($filtros['destino'])]);
        }

        if (filled($filtros['serial'] ?? null)) {
            $columna = $query->getConnection()->getDriverName() === 'pgsql' ? 'equipos::text ILIKE' : 'equipos LIKE';
            $textoJson = substr((string) json_encode($filtros['serial']), 1, -1);
            $patron = '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $textoJson).'%';

            $query->whereRaw($columna." ? ESCAPE '!'", [$patron]);
        }

        return $query;
    }
}
