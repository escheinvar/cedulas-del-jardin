<?php

namespace App\Exports;

use App\Models\lista;
use App\Models\lista_nombres;
use App\Models\lista_usos;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ReporteLista implements FromCollection,WithHeadings,WithMapping{

    protected $jardin; ##### Define variable jardin

    function __construct($jardin){ ##### Recibe $jardin desde componente
        $this->jardin = $jardin;
    }

    public function collection(){
        $lista=lista::where('lst_act','1')->where('lst_del','0')
            ->where('lst_cjarsiglas',$this->jardin)
            ->with('nombres')
            ->with('nombrescient')
            ->with('imagenes')
            ->with('usos')
            ->orderBy('lst_orden')
            ->get();
        return $lista;
    }

    public function headings():array{
        $cabecera=[
            'id',
            'jardin',

            'num.nombres.español',
            'num.audios.español',
            'num.nombres.lengua',
            'num.audios.lengua',

            'num.nombres.científicos',
            'num.fotos',

            'nombres.español',
            'nombres.lengua',
            'nombres.científicos',

            'Explicación',

            'num.usos',
            'usos',
            'Fecha de consulta',

        ];

        return $cabecera;
    }

    public function map($lista): array{
        ##### Obtiene nombres en español
        $nombresEspa=$lista->nombres->where('lstn_lencode','spa')->pluck('lstn_name')->toArray();
        ##### Obtiene nombres en lengua
        $nombresLengua=lista_nombres::where('lstn_lstid',$lista->lst_id)->where('lstn_lencode','!=','spa')->where('lstn_act','1')->where('lstn_del','0')->select(DB::raw("CONCAT(lstn_lencode,':',lstn_name) as nombre"))->pluck('nombre')->toArray();
        ##### Obtiene usos
        $usos=lista_usos::where('lsuso_act','1')->where('lsuso_lstid',$lista->lst_id)->select(DB::raw("CONCAT('[', lsuso_catego, ':', lsuso_uso, ':', lsuso_describe, ':', lsuso_parte, ']') as uso"))->pluck('uso')->toArray();

        $renglones= [
            #### id
            $lista->lst_id,
            ##### siglas de jardín
            $lista->lst_cjarsiglas,

            #### Numero de nombres en español
            count($nombresEspa),
            ##### Número de audios en español
            $lista->nombres->where('lstn_lencode','spa')->where('lstn_audio','!=','')->count(),
            #### Número de nombres en lengua
            count($nombresLengua),
            ##### Número de audios en lengua
            $lista->nombres->where('lstn_lencode','!=','spa')->where('lstn_audio','!=','')->count(),

            ##### Número de nombres científicos
            $lista->nombrescient->count(),
            ##### Número de fotos
            $lista->imagenes->count(),

            ##### Nombres en español
            implode("; ",$nombresEspa),
            ##### Nombres en lengua
            implode("; ",$nombresLengua),
            #### Nombres científicos
            implode("; ",$lista->nombrescient->pluck('lstsc_scname')->toArray()),

            ##### Explicación
            $lista->lst_notas,

            ##### Número de usos
            $lista->usos->count(),
            ##### Usos
            implode("; ",$usos),

            ##### Fecha de consulta
            date('Y-m-d'),


        ];
        return $renglones;
    }
}
