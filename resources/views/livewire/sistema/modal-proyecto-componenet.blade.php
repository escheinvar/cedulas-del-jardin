<div>
<!-- ------------------------------------------------------------------------------------------ -->
<!-- --------------------------------------- MODAL DE PROYECTO ------------------------ -->
<!-- ------------------------------------------------------------------------------------------ -->
<!-- ------------------------------------------------------------------------------------------ -->
<div wire:ignore.self class="modal fade" id="Modal_proyecto" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <!-- ----------------------------  cabeza del modal ------------------------- -->
            <div class="modal-header">
                <h3 class="modal-title">
                    @if($proyId=='0')
                        Enviando nuevo proyecto
                    @elseif($proyId > '0')
                        Proyecto {{ $tituloId }}: {{ $proy->proy_titulo }} (con {{ $cancha }})
                    @endif
                </h3>
                <button wire:click="CerrarModalProyecto()" type="button" class="btn-close" data-bs-dismiss="modal"> </button>
            </div>
            <!-- ----------------------------  cuerpo del modal ------------------------- -->
            <div class="modal-body" wire:loading.attr="disabled">
                <!---------------------------------------------------------------------------------- -->
                <!------------------------------ FORMULARIO ---------------------------------------- -->
                @if($proyId=='0')
                    <div class="row">
                        <!-- Título del proyecto -->
                        <div class="col-12 col-md-6 my-1 form-group">
                            <label for="titulo" class="form-label">Título del proyecto<red>*</red></label>
                            <input wire:model="titulo" id="titulo" class="@error('titulo') is-invalid @enderror form-control" type="text">
                            <div class="form-text">Nombre con el que identificarás el proyecto en el sistema</div>
                            @error('titulo')<error>{{ $message }}</error>@enderror
                        </div>

                        <!-- jardín -->
                        <div class="col-12 col-md-6 my-1 form-group">
                            <label for="jardin" class="form-label">Jardín Virtual<red>*</red></label>
                            <select wire:model="jardin" id="jardin" class="@error('jardin') is-invalid @enderror form-select">
                                <option value="">Indicar...</option>
                                @foreach($jardines as $j)
                                    <option value="{{ $j->cjar_siglas }}">{{ $j->cjar_siglas }} ({{ $j->cjar_nombre }})</option>
                                @endforeach
                            </select>
                            <div class="form-text">Jardín virtual al que pertenecerá la publicación</div>
                            @error('jardin')<error>{{ $message }}</error>@enderror
                        </div>
                    </div>
                @endif
                @if( $proyId > '0')
                    <!-- Autor de correspondencia y editor-->
                    <div class="row">
                        <div class="col-12 col-md-4">
                            <b>Autor correspondencia:</b>
                            <!-- nvo autor -->
                            @if((!$proy->autor1 or !$proy->autor2 or !$proy->autor3)  AND array_intersect(['admin','editor'],session('rol')))
                                <i wire:click="AbrirModalProyectoUsuario('{{ $proy->proy_id }}','autor')" class="bi bi-plus-circle-fill agregar" ></i></button>
                            @endif
                            <br>
                            <!-- Autor 1 -->
                            @if($proy->autor1)
                                {{ $proy->autor1->usrname ?? '--' }}
                                <i wire:click="BorrarAutorProyecto('{{ $proy->proy_id }}','autor1')" wire:confirm="Vas a eliminar al autor de correspondencia {{ $proy->autor1->usrname }} de este proyecto y ya no tendrá acceso. ¿Quieres continuar?" class="bi bi-trash agregar"></i>
                            @endif
                            <!-- Autor 2 -->
                            @if($proy->autor2)
                                <br> {{ $proy->autor2->usrname ?? '' }}
                                <i wire:click="BorrarAutorProyecto('{{ $proy->proy_id }}','autor2')" wire:confirm="Vas a eliminar al autor de correspondencia {{ $proy->autor2->usrname }} de este proyecto y ya no tendrá acceso. ¿Quieres continuar?" class="bi bi-trash agregar"></i>
                            @endif
                            <!-- Autor 3 -->
                            @if($proy->autor3)
                                <br> {{ $proy->autor3->usrname ?? '' }}
                                <i wire:click="BorrarAutorProyecto('{{ $proy->proy_id }}','autor3')" wire:confirm="Vas a eliminar al autor de correspondencia {{ $proy->autor3->usrname }} de este proyecto y ya no tendrá acceso. ¿Quieres continuar?" class="bi bi-trash agregar"></i>
                            @endif
                        </div>

                        <!-- editor -->
                        <div class="col-12 col-md-4">
                            <b>Editor:</b>
                            @if($proy->editor AND $proy->editor->usrname != '')
                                <br>{{ $proy->editor->usrname ?? '--' }}
                                @if(in_array('admin',session('rol')))
                                    <i wire:click="BorrarAutorProyecto('{{ $proy->proy_id }}','editor')" wire:confirm="Vas a eliminar al editor {{ $proy->editor->usrname }} de este proyecto y ya no tendrá acceso. ¿Quieres continuar?" class="bi bi-trash agregar"></i>
                                @endif

                            @else
                                @if(in_array('admin',session('rol')))
                                    <i wire:click="AbrirModalProyectoUsuario('{{ $proy->proy_id }}','editor')" class="bi bi-plus-circle-fill agregar"></i><br>
                                @endif
                            @endif
                        </div>

                        <!--Estado -->
                        <div class="col-12- col-md-4">
                            {{-- <b>Estado actual</b>: {{ $proyEdo->predo_edo }} {{ $proyEdo->predo_estado }} --}}
                            <b>Estado</b>: {{ $proy->estados->where('predo_act','1')->value('predo_edo') }} {{ $proy->estados->where('predo_act','1')->value('predo_estado')}}
                        </div>
                        <hr>
                    </div>
                    <div class="row" >
                        @if($proy->estados->where('predo_act','1')->value('predo_edo') <= '0.1')
                            <!-- Formato de envío -->
                            <div class="col-12 col-md-6 my-1 form-group">
                                <label for="ArchFormato" class="form-label">Formato de envío </label> (descargar <a href="/NormaEditorial_CartaSol-FormatoEnvio.docx" target="new_">aquí</a>)<red>*</red>
                                @if($ArchFormato =='' AND $proyArchs->where('prmat_tipo','Formato')->count() < 1)
                                    <input wire:model="ArchFormato" id="ArchFormato1" class="@error('ArchFormato') is-invalid @enderror form-control" type="file" @if($edit=='0') disabled @endif>
                                @else
                                    @foreach($proyArchs->where('prmat_tipo','Formato') as $a)
                                        <small>
                                            {{ $a->prmat_nombrearch }}
                                            @if($edit=='1')
                                                <i wire:click="EliminarArchivo('{{ $a->prmat_id }}')" wire:confirm='Estás por eliminar definitivamente el archivo {{ $a->prmat_tipo }}: "{{ $a->prmat_nombrearch }}". Esta acción no se podrá recuperar. ¿Quieres seguir?' class="bi bi-trash agregar PaClick" ></i>
                                            @endif
                                        </small>
                                    @endforeach
                                @endif
                                @error('ArchFormato')<error>{{ $message }}</error>@enderror
                            </div>

                            <!-- Carta solicitud -->
                            <div class="col-12 col-md-6  my-1 form-group">
                                <label for="ArchSol" class="form-label">Solicitud de publicación</label> (descargar <a href="/NormaEditorial_CartaSol-FormatoEnvio.docx" target="new_">aquí</a>)<red>*</red>
                                @if($ArchSol =='' AND $proyArchs->where('prmat_tipo','Solicitud')->count() < 1)
                                    <input wire:model="ArchSol" id="ArchSol" class="@error('ArchFormato') is-invalid @enderror form-control" type="file" @if($edit=='0') disabled @endif>
                                @else
                                    @foreach($proyArchs->where('prmat_tipo','Solicitud') as $a)
                                        <small>
                                            {{ $a->prmat_nombrearch }}
                                            @if($edit=='1')
                                                <i wire:click="EliminarArchivo('{{ $a->prmat_id }}')" wire:confirm='Estás por eliminar definitivamente el archivo {{ $a->prmat_tipo }}: "{{ $a->prmat_nombrearch }}". Esta acción no se podrá recuperar. ¿Quieres seguir?' class="bi bi-trash agregar PaClick" ></i>
                                            @endif
                                        </small>
                                    @endforeach
                                @endif
                                @error('ArchSol')<error>{{ $message }}</error>@enderror
                            </div>

                            <!-- Archivo principal -->
                            <div class="col-12 col-md-6 my-1 form-group">
                                <label for="ArchPpal" class="form-label">Archivo principal<red>*</red></label><br>
                                @if($ArchPpal =='' AND $proyArchs->where('prmat_tipo','Principal')->count() < 1)
                                    <input wire:model="ArchPpal" id="ArchPpal" class="@error('ArchPpal') is-invalid @enderror form-control" type="file" @if($edit=='0') disabled @endif>
                                @else
                                    @foreach($proyArchs->where('prmat_tipo','Principal') as $a)
                                        <small>
                                            {{ $a->prmat_nombrearch }}
                                            @if($edit=='1')
                                                <i wire:click="EliminarArchivo('{{ $a->prmat_id }}')" wire:confirm='Estás por eliminar definitivamente el archivo {{ $a->prmat_tipo }}: "{{ $a->prmat_nombrearch }}". Esta acción no se podrá recuperar. ¿Quieres seguir?' class="bi bi-trash agregar PaClick" ></i>
                                            @endif
                                        </small>
                                    @endforeach
                                @endif
                                @error('ArchPpal')<error>{{ $message }}</error>@enderror
                            </div>

                            <!-- Archivos adicionales -->
                            <div class="col-12 col-md-6 my-1 form-group">
                                <label for="ArchMaterial" class="form-label">Archivos adicionales <red></red></label><br>
                                @foreach($proyArchs->where('prmat_tipo','Material') as $a)
                                    <small>
                                        {{ $a->prmat_nombrearch }}
                                        @if($edit=='1')
                                            <i wire:click="EliminarArchivo('{{ $a->prmat_id }}')" wire:confirm='Estás por eliminar definitivamente el archivo {{ $a->prmat_tipo }}: "{{ $a->prmat_nombrearch }}". Esta acción no se podrá recuperar. ¿Quieres seguir?' class="bi bi-trash agregar PaClick" ></i>
                                        @endif
                                    </small>
                                @endforeach
                                <input wire:model="ArchMaterial" id="ArchMaterial" class="@error('ArchMaterial') is-invalid @enderror form-control" type="file" @if($edit=='0') disabled @endif>
                                <div class="form-text"></div>
                                @error('ArchMaterial')<error>{{ $message }}</error>@enderror
                            </div>
                        @endif

                        @if( $proy->estados->where('predo_act','1')->value('predo_edo') > '0.1')
                            <!-- Archivos de revisión -->
                            <div class="col-12 my-1 form-group">
                                <label for="ArchRevision" class="form-label">Archivos del proceso: <red></red></label><br>
                                @foreach($proyArchs->where('prmat_tipo','Revision') as $a)
                                    <small><br>
                                        {{ $a->prmat_nombrearch }}
                                        @if($edit=='1')
                                            <i wire:click="EliminarArchivo('{{ $a->prmat_id }}')" wire:confirm='Estás por eliminar definitivamente el archivo {{ $a->prmat_tipo }}: "{{ $a->prmat_nombrearch }}". Esta acción no se podrá recuperar. ¿Quieres seguir?' class="bi bi-trash agregar PaClick" ></i>
                                        @endif
                                    </small>
                                @endforeach
                                <input wire:model="ArchRevision" id="ArchRevision" class="@error('ArchRevision') is-invalid @enderror form-control" type="file" @if($edit=='0') disabled @endif>
                                <div class="form-text"></div>
                                @error('ArchRevision')<error>{{ $message }}</error>@enderror
                            </div>
                        @endif
                    </div>
                @endif

                <!---------------------------------------------------------------------------------- -->
                <!--------------------------- FORMULARIO COMENTARIOS ------------------------------- -->
                @if($proyId > '0')
                    <div class="row" >
                        <div class="col-12 my-1 form-group">
                            <label for="NvoComents" class="form-label">Comentarios<red></red></label>
                            <textarea wire:model="NvoComents" id="NvoComents" class="@error('NvoComents') is-invalid @enderror form-control" rows="5" @if($edit=='0') disabled @endif></textarea>
                            <div class="form-text"></div>
                            @error('NvoComents')<error>{{ $message }}</error>@enderror
                        </div>
                    </div>
                @endif


                <!---------------------------------------------------------------------------------- -->
                <!--------------------------- BOTONES DE ACCIÓN ------------------------------------ -->
                @if($edit=='0')
                    <error class="parpadeo">En espera del {{ $cancha }}</error>
                @endif

                @if(in_array('admin',session('rol')))
                    <div class="row">
                        <div style="margin:15px;">
                            <!-- Botones de Acciones del Administrador -->
                            <button wire:click="CambiaEstado('0.3')" class="btn btn-sm btn-primary bi bi-slash-circle"
                                style="margin:7px;display:{{ $Arechaza }};"
                                wire:confirm='Estás por rechazar una propuesta de publicación ¿Seguro deseas continuar?'>
                                Rechazar Proyecto
                            </button>
                            <button wire:click="CambiaEstado('0.4')" class="btn btn-sm btn-primary bi bi-pencil-square"
                                style="margin:7px;display:{{ $Amodif }};">
                                Regresar a autor
                            </button>
                            @if(isset($proy->editor) AND $proy->editor->count() > '0')
                                <button wire:click="CambiaEstado('1.0')" class="btn btn-sm btn-primary bi bi-pencil-square"
                                    style="margin:7px;display:{{ $Amodif }};">
                                    Enviar a editor
                                </button>
                            @else
                                <error>Asignar editor</error>
                            @endif

                            <i wire:click="VerCambiaJardin()"  class="bi bi-house-x agregar PaClick"> Cambiar jardín</i>
                        </div>
                    </div>
                    <div class="row">
                        @if($VerCambioJardin=='1')
                            <!-- Lista de jardines para cambio -->
                            <div class="col-8 col-md-5 my-1 form-group">
                                <label for="NuevoJardin" class="form-label">Indica el nuevo jardín<red></red></label>
                                <select wire:model="NuevoJardin" id="NuevoJardin" class="@error('NuevoJardin') is-invalid @enderror form-select">
                                    <option value="">Indicar...</option>
                                    @foreach($jardines->where('cjar_siglas','!=',$proy->proy_jardin) as $j)
                                        <option value="{{ $j->cjar_siglas }}">({{ $j->cjar_siglas }}) {{ $j->cjar_name }}</option>
                                    @endforeach
                                </select>
                                <div class="form-text"></div>
                                @error('NuevoJardin')<error>{{ $message }}</error>@enderror
                            </div>
                            <div class="col-4 col-md-5 my-1 form-group">
                                <br><br>
                                <button wire:click='CambiaJardin()'class="btn btn-primary">Cambiar</button>
                            </div>
                        @endif
                    </div>
                @endif

                <div style="margin:15px;">
                    <a href="/admin_cedulas" style="display:{{ $BirApub }}">
                        {{-- <button  class="btn btn-sm btn-primary bi bi-person-fill-check"
                            style="margin:7px;"> --}}
                            Ir a sección de publicaciones
                        {{-- </button> --}}
                    </a>
                    @if(in_array('admin',session('rol')))
                        <button  class="btn btn-sm btn-primary bi bi-person-fill-check"
                            style="margin:7px; display:{{ $BirApub }}">
                            Regresar a proyecto
                        </button>
                    @endif
                </div>
                @if($proyId > '0')
                    <div style="float:left;">
                        <i wire:click='EliminarProyecto()' wire:confirm='Vas a eliminar todo el proyecto, sus avances y todos sus archivos y tendrás que volver a iniciar el proyecto. ¿Estás seguro de que quieres continuar?' class="bi bi-trash agregar"> Eliminar proyecto</i>
                    </div>
                    <div style="float:right;">
                        <i wire:click='ArchivarProyecto()' class="bi bi-archive-fill agregar"> @if($proy->proy_act=='1')Archivar proyecto @else Desarchivar proyecto @endif</i>
                    </div>
                @endif
            </div>

            <!-- ---------------------------- pie del modal ----------------------------- -->
            <div class="modal-footer">
                @if($proyId =='0')
                    <button wire:click="CrearProyecto()" class="btn btn btn-primary bi bi-cloud-plus-fill"
                        style="margin:7px;display:{{ $Bcrear }};">
                        Crear proyecto
                    </button>
                @endif

                @if($proyId > '0' AND $SoyAutor=='1')
                    <!-- Botones de Acciones del Autor -->
                    <div style="margin:15px;">
                        <button wire:click="CambiaEstado('0.2')" class="btn btn btn-primary bi bi-person-add"
                            style="margin:7px;display:{{ $Badmin }};">
                            Enviar artículo.
                        </button>
                        <button wire:click="CambiaEstado('0.5')" class="btn btn btn-primary bi bi-person-add"
                            style="margin:7px;display:{{ $Badmin2 }};">
                            Enviar artículo
                        </button>
                        <button wire:click="CambiaEstado('1.2')" class="btn btn btn-primary bi bi-person-fill-check"
                            style="margin:7px;display:{{ $Beditor }};">
                            Enviar a editor
                        </button>
                    </div>
                @endif

                @if($proyId > '0' AND $SoyEditor=='1' )
                    <div style="margin:15px;">
                    <!-- Botones de Acciones del editor -->
                        <button wire:click="CambiaEstado('1.0')" class="btn btn-sm btn-primary bi bi-eye"
                            style="margin:7px;display:{{ $Arevisor }};">
                            Asignar revisores
                        </button>
                        <button wire:click="CambiaEstado('1.1')" class="btn btn-sm btn-primary bi bi-check2-all"
                            style="margin:7px;display:{{ $Aautor }};">
                            Regresar a autor
                        </button>
                        <button wire:click="CambiaEstado('2.0')" class="btn btn-sm btn-primary bi bi-check2-all"
                            style="margin:7px;display:{{ $Aautoriza }};">
                            Iniciar publicación
                        </button>
                    </div>
                @endif
                <button wire:click="CerrarModalProyecto()" class="btn btn-secondary">Cerrar</button>

            </div>
        </div>
    </div>
</div>

@if($edit=='1')
    <livewire:sistema.modal-admin-cedula-component />
@endif
<livewire:sistema.modal-proyecto-usuario-component />

<!-- ----------------------------- TERMINA MODAL ROLES DE USUARIO ------------------------- -->
<!-- -------------------------------------------------------------------------------------- -->
<!-- -------------------------------------------------------------------------------------- -->
    <script>
        /* ### Script para abrir y cerrar Modal */
        Livewire.on('AbreModalProyecto', () => {
            $('#Modal_proyecto').modal('show');
        });
        Livewire.on('CierraModalProyecto', () => {
            $('#Modal_proyecto').modal('hide');
            if(event.detail.reload == '1'){
                window.location.reload();
            }
        });
        Livewire.on('RecargaModalProyecto', () => {
            $('#Modal_proyecto').modal('reload');
        });


        /* ### Script para abrir mensaje */
        Livewire.on('AvisoExitoProyecto',()=>{
            alert(event.detail.msj);
        })





        /* ### Script para mostrar botón personalizado de input=file */
        document.getElementById('ArchFormato2').addEventListener('click', function() {
           document.getElementById('ArchFormato1').click();
        });

        /* #### Recibe variable desde un componente externo y lo manda a livewire */
        Livewire.on('RecibeVariablesDeModalProyectoUsuario',() => {
           @this.set('proy',event.detail.dato, live=true);
        });

        /* #### Reiniciar la página */
        Livewire.on('RecargarPaginaModalProyecto',() => {
            location.reload();
            // window.location.href;
        });
    </script>
</div>
