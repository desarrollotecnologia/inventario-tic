<?php

namespace App\Models;

use App\Models\Concerns\FiltraActasPorDestinoYSerial;
use Database\Factories\ActaEntregaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'ciudad',
    'fecha',
    'representante',
    'destino',
    'proposito',
    'entregado_por_nombre',
    'entregado_por_cargo',
    'recibido_por_nombre',
    'recibido_por_documento',
    'equipos',
])]
class ActaEntrega extends Model
{
    /** @use HasFactory<ActaEntregaFactory> */
    use FiltraActasPorDestinoYSerial;

    use HasFactory;

    protected $table = 'actas_entrega';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'fecha' => 'date',
            'equipos' => 'array',
        ];
    }

    public function textoIntroduccion(): string
    {
        $texto = 'COLBEEF S.A.S por medio de '.$this->representante
            .', hace entrega de los dispositivos detallados a continuación a '
            .$this->destino;

        if (filled($this->proposito)) {
            $texto .= ' '.$this->proposito;
        }

        return $texto.'.';
    }

    public function fechaFormateada(): string
    {
        $meses = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre',
        ];

        $fecha = $this->fecha;

        if ($fecha === null) {
            return '';
        }

        return $this->ciudad.' '.$fecha->format('d').' '.$meses[(int) $fecha->format('n')].' '.$fecha->format('Y');
    }
}
