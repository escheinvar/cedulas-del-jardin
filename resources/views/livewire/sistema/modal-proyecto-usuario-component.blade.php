<div>
<!-- ------------------------------------------------------------------------------------------ -->
<!-- --------------------------------------- MODAL PARA AGREGAR PARTÍCIPE A PROYECTO ------------------------ -->
<!-- ------------------------------------------------------------------------------------------ -->
<!-- ------------------------------------------------------------------------------------------ -->
<div wire:ignore.self class="modal fade" id="Modal_proyecto_usuario" tabindex="-1" role="dialog">
<div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
    	<!-- ----------------------------  cabeza del modal ------------------------- -->
        <div class="modal-header">
            <h3 class="modal-title">
                Agregar {{ $usr_rol }}
            </h3>
            <button wire:click="CerrarModalDeProyectoUsuario()" type="button" class="btn-close" data-bs-dismiss="modal"> </button>
        </div>
        <!-- ----------------------------  cuerpo del modal ------------------------- -->
        <div class="modal-body" wire:loading.attr="disabled">
            <!-- Selecciona Editor -->
            <div class="row">
                <div class="col-12 my-1 form-group">
                    <label for="NuevaPersona" class="form-label">Indica al {{ $usr_rol }}<red></red></label>
                    <select wire:model="NuevaPersona" id="NuevaPersona" class="@error('NuevaPersona') is-invalid @enderror form-select" >
                        <option value="">Indicar...</option>
                        @foreach($personas as $e)
                            <option value="{{ $e->rol_usrid }}">{{ $e->nombre }} {{ $e->apellido }} ({{ $e->rol_cjarsiglas }})</option>
                        @endforeach
                    </select>
                    <div class="form-text"></div>
                    @error('NuevaPersona')<error>{{ $message }}</error>@enderror
                </div>
            </div>


        </div>

        <!-- ---------------------------- pie del modal ----------------------------- -->
        <div class="modal-footer">
            <button wire:click="CerrarModalDeProyectoUsuario" class="btn btn-secondary">Cerrar</button>
            <button wire:click="GuardarUsuario()" wire:loading.attr="disabled" class="btn btn-primary">Guardar</button>
            <span wire:loading style="display:none;"><red>pensando...</red> </span>
        </div>
    </div>
</div>
</div>




<!-- ----------------------------- TERMINA MODAL ROLES DE USUARIO ------------------------- -->
<!-- -------------------------------------------------------------------------------------- -->
<!-- -------------------------------------------------------------------------------------- -->
    <script>
        /* ### Script para abrir y cerrar Modal */
        Livewire.on('AbreModalDeProyectoParaUsuario', () => {
            $('#Modal_proyecto_usuario').modal('show');
        });
        Livewire.on('CierraModalDeProyectoParaUsuario', () => {
            $('#Modal_proyecto_usuario').modal('hide');
            if(event.detail.reload == '1'){
                window.location.reload();
            }
        });


        /* ### Script para abrir mensaje */
        Livewire.on('AvisoExito',()=>{
            alert(event.detail.msj);
        })

        /* ### Script para mostrar botón personalizado de input=file */
        //document.getElementById('MiBotonPersonalizado').addEventListener('click', function() {
        //    document.getElementById('MiInputFile').click();
        //});

        /* #### Recibe variable desde un componente externo y lo manda a livewire
           #### Usar: $this->dispatch('RecibeVariables',dato:'valor');*/
        //Livewire.on('RecibeVariables',() => {
        //    @this.set('ModeloWire',event.detail.dato, live=true);
        //});

        /* #### Reiniciar la página */
        Livewire.on('RecargarPagina',() => {
            location.reload();
            // window.location.href;
        });
    </script>


</div>
