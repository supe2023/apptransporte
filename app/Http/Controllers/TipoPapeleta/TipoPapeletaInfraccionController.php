<?php

namespace App\Http\Controllers\TipoPapeleta;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TipoPapeletaInfraccionController extends Controller
{   
    public $infracciones = [
        [
            'tipopap'=>'A',
            'data'=>[
                ['id'=>'M01','descripcion'=>'M01'],
                ['id'=>'M02','descripcion'=>'M02'],
                ['id'=>'M03','descripcion'=>'M03'],            
                ['id'=>'M04','descripcion'=>'M04'],  
                ['id'=>'M27','descripcion'=>'M27'], 
                ['id'=>'M33','descripcion'=>'M33'], 
                ['id'=>'M37','descripcion'=>'M37'], 
                ['id'=>'M38','descripcion'=>'M38'], 
                ['id'=>'M39','descripcion'=>'M39'], 
                ['id'=>'M42','descripcion'=>'M42'],
                ['id'=>'G54','descripcion'=>'G54'],
            ] 
        ],
        [
            'tipopap'=>'AC',
            'data'=>[
                ['id'=>'TX01','descripcion'=>'TX01'],
                ['id'=>'TX10','descripcion'=>'TX10'],
                ['id'=>'TX11','descripcion'=>'TX11'],            
                ['id'=>'TX12','descripcion'=>'TX12'],  
                ['id'=>'TX18','descripcion'=>'TX18'],                
                ['id'=>'TX21','descripcion'=>'TX21'], 
                ['id'=>'TX25','descripcion'=>'TX25'], 
                ['id'=>'TX28','descripcion'=>'TX28'], 
                ['id'=>'TX29','descripcion'=>'TX29'], 
                ['id'=>'TX30','descripcion'=>'TX30'], 
                ['id'=>'TX32','descripcion'=>'TX32'], 
                ['id'=>'TX33','descripcion'=>'TX33'],
                ['id'=>'TX36','descripcion'=>'TX36'],
                ['id'=>'TR01','descripcion'=>'TR01'],
                ['id'=>'TR02','descripcion'=>'TR02'],
                ['id'=>'TR03','descripcion'=>'TR03'],
                ['id'=>'TR04','descripcion'=>'TR04'],
                ['id'=>'TR11','descripcion'=>'TR11'],
                ['id'=>'TR12','descripcion'=>'TR12'],
                ['id'=>'TR14','descripcion'=>'TR14'],
                ['id'=>'TR15','descripcion'=>'TR15'],
                ['id'=>'TR17','descripcion'=>'TR17'],
                ['id'=>'TR18','descripcion'=>'TR18'],
                ['id'=>'TR21','descripcion'=>'TR21'],
                ['id'=>'TR22','descripcion'=>'TR22'],
                ['id'=>'TR23','descripcion'=>'TR23'],
                ['id'=>'TR28','descripcion'=>'TR28'],
                ['id'=>'TR29','descripcion'=>'TR29'],
                ['id'=>'TR30','descripcion'=>'TR30'],
                ['id'=>'TR31','descripcion'=>'TR31'],
                ['id'=>'TR32','descripcion'=>'TR32'],
                ['id'=>'TR33','descripcion'=>'TR33'],
                ['id'=>'TR34','descripcion'=>'TR34'],
            ] 
        ],
        [
            'tipopap'=>'VM',
            'data'=>[
                ['id'=>'TM01','descripcion'=>'TM01'],                
                ['id'=>'TM02','descripcion'=>'TM02'],    
                ['id'=>'TM03','descripcion'=>'TM03'],    
                ['id'=>'TM04','descripcion'=>'TM04'],    
                ['id'=>'TM05','descripcion'=>'TM05'],    
                ['id'=>'TM06','descripcion'=>'TM06'],    
                ['id'=>'TM07','descripcion'=>'TM07'],    
                ['id'=>'TM08','descripcion'=>'TM08'],    
                ['id'=>'TM09','descripcion'=>'TM09'],    
                ['id'=>'TM10','descripcion'=>'TM10'],                    
                ['id'=>'TM11','descripcion'=>'TM11'],   
                ['id'=>'TM14','descripcion'=>'TM14'],   
                ['id'=>'TM16','descripcion'=>'TM16'],   
                ['id'=>'TM18','descripcion'=>'TM18'],
                   
            ] 
        ],
        [
            'tipopap'=>'P',
            'data'=>[
                ['id'=>'M01','descripcion'=>'M01'],
                ['id'=>'M02','descripcion'=>'M02'],
                ['id'=>'M03','descripcion'=>'M03'],            
                ['id'=>'M04','descripcion'=>'M04'],  
                ['id'=>'M27','descripcion'=>'M27'], 
                ['id'=>'M33','descripcion'=>'M33'], 
                ['id'=>'M37','descripcion'=>'M37'], 
                ['id'=>'M38','descripcion'=>'M38'], 
                ['id'=>'M39','descripcion'=>'M39'], 
                ['id'=>'M42','descripcion'=>'M42'],
                ['id'=>'G54','descripcion'=>'G54'],     
                ['id'=>'TX01','descripcion'=>'TX01'],
                ['id'=>'TX10','descripcion'=>'TX10'],
                ['id'=>'TX11','descripcion'=>'TX11'],            
                ['id'=>'TX12','descripcion'=>'TX12'],  
                ['id'=>'TX18','descripcion'=>'TX18'],                
                ['id'=>'TX21','descripcion'=>'TX21'], 
                ['id'=>'TX25','descripcion'=>'TX25'], 
                ['id'=>'TX28','descripcion'=>'TX28'], 
                ['id'=>'TX29','descripcion'=>'TX29'], 
                ['id'=>'TX30','descripcion'=>'TX30'], 
                ['id'=>'TX32','descripcion'=>'TX32'], 
                ['id'=>'TX33','descripcion'=>'TX33'],
                ['id'=>'TX36','descripcion'=>'TX36'],
                ['id'=>'TR01','descripcion'=>'TR01'],
                ['id'=>'TR02','descripcion'=>'TR02'],
                ['id'=>'TR03','descripcion'=>'TR03'],
                ['id'=>'TR04','descripcion'=>'TR04'],
                ['id'=>'TR11','descripcion'=>'TR11'],
                ['id'=>'TR12','descripcion'=>'TR12'],
                ['id'=>'TR14','descripcion'=>'TR14'],
                ['id'=>'TR15','descripcion'=>'TR15'],
                ['id'=>'TR17','descripcion'=>'TR17'],
                ['id'=>'TR18','descripcion'=>'TR18'],
                ['id'=>'TR21','descripcion'=>'TR21'],
                ['id'=>'TR22','descripcion'=>'TR22'],
                ['id'=>'TR23','descripcion'=>'TR23'],
                ['id'=>'TR28','descripcion'=>'TR28'],
                ['id'=>'TR29','descripcion'=>'TR29'],
                ['id'=>'TR30','descripcion'=>'TR30'],
                ['id'=>'TR31','descripcion'=>'TR31'],
                ['id'=>'TR32','descripcion'=>'TR32'],
                ['id'=>'TR33','descripcion'=>'TR33'],
                ['id'=>'TR34','descripcion'=>'TR34'],
                ['id'=>'TM01','descripcion'=>'TM01'],                
                ['id'=>'TM02','descripcion'=>'TM02'],    
                ['id'=>'TM03','descripcion'=>'TM03'],    
                ['id'=>'TM04','descripcion'=>'TM04'],    
                ['id'=>'TM05','descripcion'=>'TM05'],    
                ['id'=>'TM06','descripcion'=>'TM06'],    
                ['id'=>'TM07','descripcion'=>'TM07'],    
                ['id'=>'TM08','descripcion'=>'TM08'],    
                ['id'=>'TM09','descripcion'=>'TM09'],    
                ['id'=>'TM10','descripcion'=>'TM10'],                    
                ['id'=>'TM11','descripcion'=>'TM11'],   
                ['id'=>'TM14','descripcion'=>'TM14'],   
                ['id'=>'TM16','descripcion'=>'TM16'],   
                ['id'=>'TM18','descripcion'=>'TM18'],     
            ] 
        ],
        [
            'tipopap'=>'RAS',
            'data'=>[
                ['id'=>'03-012','descripcion'=>'03-012'],                
            ] 
        ],
        [
            'tipopap'=>'D',
            'data'=>[
                ['id'=>'TX01','descripcion'=>'TX01'],
                ['id'=>'TX10','descripcion'=>'TX10'],
                ['id'=>'TX11','descripcion'=>'TX11'],            
                ['id'=>'TX12','descripcion'=>'TX12'],  
                ['id'=>'TX18','descripcion'=>'TX18'],                
                ['id'=>'TX21','descripcion'=>'TX21'], 
                ['id'=>'TX25','descripcion'=>'TX25'], 
                ['id'=>'TX28','descripcion'=>'TX28'], 
                ['id'=>'TX29','descripcion'=>'TX29'], 
                ['id'=>'TX30','descripcion'=>'TX30'], 
                ['id'=>'TX32','descripcion'=>'TX32'], 
                ['id'=>'TX33','descripcion'=>'TX33'],
                ['id'=>'TX36','descripcion'=>'TX36'],
                ['id'=>'TR01','descripcion'=>'TR01'],
                ['id'=>'TR02','descripcion'=>'TR02'],
                ['id'=>'TR03','descripcion'=>'TR03'],
                ['id'=>'TR04','descripcion'=>'TR04'],
                ['id'=>'TR11','descripcion'=>'TR11'],
                ['id'=>'TR12','descripcion'=>'TR12'],
                ['id'=>'TR14','descripcion'=>'TR14'],
                ['id'=>'TR15','descripcion'=>'TR15'],
                ['id'=>'TR17','descripcion'=>'TR17'],
                ['id'=>'TR18','descripcion'=>'TR18'],
                ['id'=>'TR21','descripcion'=>'TR21'],
                ['id'=>'TR22','descripcion'=>'TR22'],
                ['id'=>'TR23','descripcion'=>'TR23'],
                ['id'=>'TR28','descripcion'=>'TR28'],
                ['id'=>'TR29','descripcion'=>'TR29'],
                ['id'=>'TR30','descripcion'=>'TR30'],
                ['id'=>'TR31','descripcion'=>'TR31'],
                ['id'=>'TR32','descripcion'=>'TR32'],
                ['id'=>'TR33','descripcion'=>'TR33'],
                ['id'=>'TR34','descripcion'=>'TR34'],
            ] 
        ],
                   
    ];

    public function index(Request $request){

        $data = [];

        $tipopapeleta = $request->tipopapeleta;

        foreach($this->infracciones as $infraccion){
            //dd($infraccion);
			if($infraccion['tipopap']==$tipopapeleta){
				$data= $infraccion['data'];
			}
        }
        
        return response()->json(['data'=>$data],200);

    }
}
