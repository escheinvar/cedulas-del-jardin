<?php

namespace App\Livewire\Sistema;

use App\Models\proy_proyectos;
use App\Models\UserRolesModel;
use Livewire\Attributes\On;
use Livewire\Component;

class ModalProyectoUsuarioComponent extends Component
{
    /*####################################################
    ###### Para ejecutarse, requiere de la función:
    public function AbrirModalProyectoUsuario($proyid,$rol){
        #####<livewire:sistema.modal-proyecto-usuario-component />
        $datos=[
            'proyId'=>$proyid,   ### proy_id o 0 para nuevo
            'rol'=>$rol,
        ];
        $this->dispatch('AbreModalDeProyectoParaUsuario',$datos);
    }
    ####################################################*/

    public $usr_proyId, $usr_rol; #### variables desde componente externo

    public $NuevaPersona;

    #[On('AbreModalDeProyectoParaUsuario')]
    public function MontandoElModal($datos){
        $this->usr_proyId=$datos['proyId'];
        $this->usr_rol=$datos['rol'];  ####['editor','autor']
    }

    public function CerrarModalDeProyectoUsuario(){
        $this->reset(['NuevaPersona']);
        $this->dispatch('CierraModalDeProyectoParaUsuario',reload:0);
    }

    public function GuardarUsuario(){
        if($this->usr_rol=='editor'){
            proy_proyectos::where('proy_id',$this->usr_proyId)->update([
                'proy_editor'=>$this->NuevaPersona,
            ]);
        }elseif($this->usr_rol=='autor'){
            $aut1=proy_proyectos::where('proy_id',$this->usr_proyId)->value('proy_autor1');
            $aut2=proy_proyectos::where('proy_id',$this->usr_proyId)->value('proy_autor2');
            $aut3=proy_proyectos::where('proy_id',$this->usr_proyId)->value('proy_autor3');
            if($aut1==''){
                proy_proyectos::where('proy_id',$this->usr_proyId)->update([
                    'proy_autor1'=>$this->NuevaPersona,
                ]);
            }elseif($aut2==''){
                proy_proyectos::where('proy_id',$this->usr_proyId)->update([
                    'proy_autor2'=>$this->NuevaPersona,
                ]);
            }elseif($aut3==''){
                proy_proyectos::where('proy_id',$this->usr_proyId)->update([
                    'proy_autor3'=>$this->NuevaPersona,
                ]);
            }
        }


        #### Envia datos a modal-proyecto-componente
        $this->dispatch('RecargaModalDeProyecto');

        $this->CerrarModalDeProyectoUsuario();
    }

    public function render() {
        if($this->usr_proyId > '0'){
            $jardin=proy_proyectos::where('proy_id',$this->usr_proyId)->value('proy_jardin');
            $editores=UserRolesModel::where('rol_crolrol','editor')
                ->where(function($q)use($jardin){
                    return $q
                    ->where('rol_cjarsiglas','todos')
                    ->orWhere('rol_cjarsiglas',$jardin);
                })
                ->where('rol_act','1')
                ->where('rol_del','0')
                ->leftJoin('users','rol_usrid','=','id')
                ->select(['rol_usrid','rol_cjarsiglas','rol_crolrol','nombre','apellido'])
                ->orderBy('nombre')
                ->get();
            $autores=UserRolesModel::where('rol_crolrol','autor')
                ->where(function($q)use($jardin){
                    return $q
                    ->where('rol_cjarsiglas','todos')
                    ->orWhere('rol_cjarsiglas',$jardin);
                })
                ->where('rol_act','1')
                ->where('rol_del','0')
                ->leftJoin('users','rol_usrid','=','id')
                ->select(['rol_usrid','rol_cjarsiglas','rol_crolrol','nombre','apellido'])
                ->orderBy('nombre')
                ->get();
        }else{
            $editores=collect();
            $autores=collect();
        }

        ##### define tipo de usuario.
        $personas=[];
        if($this->usr_rol=='editor'){
            $personas=$editores;
        }elseif($this->usr_rol=='autor'){
            $personas=$autores;
        }

        return view('livewire.sistema.modal-proyecto-usuario-component',[
            'personas'=>$personas,
        ]);
    }
}
