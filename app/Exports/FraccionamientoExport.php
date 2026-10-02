<?php

namespace App\Exports;

use App\Detalle;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use DB;
use App\Fraccionamiento;

class FraccionamientoExport implements FromQuery,WithTitle,WithHeadings,WithMapping,WithStyles,ShouldAutoSize
{
    private $request;

    private $i = 1;

    public function __construct(Request $request){

        $this->request = $request;        
    }

    public function query()
    {
        $request = $this->request;                 
    
        $user = Auth::user();

        return Fraccionamiento::query()
        ->with('estado','fraccionamiento_file')->isActive()->where(function($q)use($request){
            
            $q = $q->where('estado_id','<>',Detalle::ID_FRACCIONAMIENTO_REGISTRADO);

            if($request->estado_id!='null'){
                $q = $q->where('estado_id',$request->estado_id);
            }
            if($request->periodo){
                $q = $q->where(DB::raw('year(fecha)'),$request->periodo);
            } 

            if($request->mes!='null'){
                $q = $q->where(DB::raw('month(fecha)'),$request->mes);
            }            

            if($request->indicador!='null'){
                if($request->indicador==1){
                    $q = $q->whereNotNull('nro_expediente');
                }
                
                if($request->indicador==2){
                    $q = $q->whereNull('nro_expediente');
                }
                if($request->indicador==3){

                    if($request->ind_coactivo!='null'){
                        if($request->ind_coactivo==1){
                            $q = $q->whereNotNull('nro_expediente');
                        }
                        
                        if($request->ind_coactivo==2){
                            $q = $q->whereNull('nro_expediente');
                        }
                    }
                    $q = $q->where('estado_id','<>',Detalle::ID_FRACCIONAMIENTO_REGISTRADO);
                }                
                if($request->indicador==4){
                    if($request->ind_coactivo!='null'){
                        if($request->ind_coactivo==1){
                            $q = $q->whereNotNull('nro_expediente');
                        }
                        
                        if($request->ind_coactivo==2){
                            $q = $q->whereNull('nro_expediente');
                        }
                    }
                    $q = $q->whereIn('estado_id',[Detalle::ID_FRACCIONAMIENTO_APROBADO,Detalle::ID_FRACCIONAMIENTO_PERDIDA]);
                } 
                if($request->indicador==5){
                    if($request->ind_coactivo!='null'){
                        if($request->ind_coactivo==1){
                            $q = $q->whereNotNull('nro_expediente');
                        }
                        
                        if($request->ind_coactivo==2){
                            $q = $q->whereNull('nro_expediente');
                        }
                    }
                    $q = $q->whereIn('estado_id',[Detalle::ID_FRACCIONAMIENTO_DESAPROBADO]);
                }                
            }

            return $q;
        })        
        ->orderBy('id','DESC');
    }

    public function title(): string
    {
        return 'ventas por cliente';
    }

    public function headings(): array
    {
        return [
            'NRO'            
            ,'FECHA'            
            ,'SOLICITANTE'   
            ,'DNI' 
            ,'CELULAR'
            ,'CORREO'          
            ,'PLACA'
            ,'PAPELETA'
            ,'EXP. COACTIVO'
            ,'ESTADO'
            ,'ESTADO CPK'
            ,'SITUACION CPK'
            ,'CUOTA'
            ,'NRO CUOTAS'
            ,'PAGO'
            ,'TOTAL A PAGAR'
        ];
    }

    public function map($row): array
    {                   
        return [                       
            $this->i ++            
            ,$row->fecha_formateado
            ,$row->solicitante
            ,$row->dni                
            ,$row->celular                
            ,$row->correo                
            ,$row->placa                
            ,$row->papeleta                
            ,$row->nro_expediente                
            ,$row->estado->descripcion
            ,($row->papeleta_estado)?$row->papeleta_estado->estado:''
            ,($row->papeleta_estado)?$row->papeleta_estado->movimiento:''
            ,($row->detalle_pago)?(string)$row->detalle_pago['cuotas_pagadas']:''
            ,($row->detalle_pago)?(string)$row->detalle_pago['cuotas_total']:''
            ,($row->detalle_pago)?(string)$row->detalle_pago['monto_pagadas']:''
            ,($row->detalle_pago)?(string)$row->detalle_pago['monto_total']:''

        ];
    }

    public function styles(Worksheet $sheet)
    {       
        $styleArray = [
            'font' => [
                'bold' => true,
                'color'=> array('rgb' => 'FFFFFF'),
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
            ],            
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,            
                'color'=> array('argb' => '184380'),               
            ],
        ];
        
        $sheet->getStyle('A1:P1')->applyFromArray($styleArray);
    }

    public function columnFormats(): array
    {
        return [
            'M' => NumberFormat::FORMAT_TEXT,            
            'N' => NumberFormat::FORMAT_TEXT,            
            'O' => NumberFormat::FORMAT_TEXT,            
            'P' => NumberFormat::FORMAT_TEXT,            
        ];
    }
}
