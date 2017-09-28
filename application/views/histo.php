<!DOCTYPE html>
<html>
<head>
	<link rel="stylesheet" href="<?=base_url();?>js/DataTables-1.10.6/media/css/jquery.dataTables.css" >
	<link rel="stylesheet" href="<?=base_url();?>js/DataTables-1.10.6/extensions/Responsive/css/dataTables.responsive.css" >             	
        <link rel="stylesheet" href="<?=base_url();?>js/bootstrap3-dialog-master/dist/css/bootstrap-dialog.min.css" >              
        <link rel="stylesheet" href="<?=base_url();?>js/bootstrap-datepicker-master/dist/css/bootstrap-datepicker.css" >              


</head>
<style>
    .navbar-static-top{
        position:fixed;
        z-index: 1;
        top:81px;
        background-color:#9a9393;
    }
    .foto-img{
        clear: both;
        margin-top: 40px;
    }
</style>
    <body>
	<div id="wrapper">             
		<div id="page-wrapper">
                    <nav class="navbar navbar-default navbar-static-top" role="navigation">

                               <div class="navbar-header">
                                   <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".histo-collapse">
                                       <span class="sr-only">Toggle navigation</span>
                                       <span class="icon-bar"></span>
                                       <span class="icon-bar"></span>
                                       <span class="icon-bar"></span>
                                   </button>
                               </div>                   
                               <div class="navbar-default nava2" role="navigation">
                                    <div class="histo-collapse">
                                        <ul class="nav nav-pills">
                                          <li role="presentation"><a href="#filiatorios">Filiatorios</a></li>
                                          <li role="presentation"><a href="#anamnesis">Anamnesis</a></li>
                                          <li role="presentation"><a href="#medidas">Medidas</a></li>
                                          <li role="presentation"><a href="#tratamientos">Tratamientos</a></li>
                                        </ul>  
                                    </div>
                               </div>
                    </nav> 
                    <div class="row foto-img">
                        
                            <div class="col-xs-6 col-md-2">
                                <img class="img-responsive img-rounded" id="fotoPerfil">                                
                                <input id="uploadFotoPerfil" type="file" name="pic" accept="image/*;capture=camera">                        
                            </div>
                        
                    </div>                 
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="panel panel-default" id="filiatorios">
                                <div class="panel-heading">
                                    <h4>Datos Filiatorios  </h4>
                                </div>
                                <div class="panel-body">
                                    <div id="rowFiliatorio"  class="row">                                        
                                            <form id="formFiliatorio" role="form">
                                                <fieldset>                                                
                                                    <div class="form-group">
                                                        <div class="col-md-12">   
                                                            <div class ="row">
                                                                <div class="col-md-6">
                                                                    <label>Fecha Ingreso:</label>
                                                                    <div class="input-group date">
                                                                      <input id="fec_ingreso" name="fec_ingreso" class="form-control input-append date" data-date-format="dd/mm/yyyy"><span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                                                                    </div>  
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">   
                                                            <label>Nombre:</label>
                                                            <input name="nombre" id ="txtNombre" class="form-control">
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <label>Apellido:</label>
                                                            <input name="apellido" id ="txtApellido" class="form-control">
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <label>Fecha Nacimiento:</label>
                                                            <div class="input-group date">
                                                              <input id="fec_nac" name="fec_nac" class="form-control input-append date" data-date-format="dd/mm/yyyy"><span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <label>Edad:</label>
                                                            <input name="edad" id="txtEdad" class="form-control" name="edad" min="1" max="120" value="" onkeypress="return isNumberKey(event)">
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <label>Ocupacion:</label>
                                                            <input name="ocupacion" id ="txtOcupacion" class="form-control">                                                            
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <label>Hijos: </label>
                                                            <input name="hijos" id="txtHijos" class="form-control" name="hijos" min="0" max="20" value="" onkeypress="return isNumberKey(event)">                                                
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <label>Direcci&oacute;n:</label>
                                                            <input name="direccion" id ="txtDireccion" class="form-control">
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <label>Codigo Postal:</label>
                                                            <input name="codpostal" id ="txtCodPostal" class="form-control">
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <label>Tel&eacute;fono:</label>
                                                            <input name="telefono" id ="txtTelefono" type="tel" class="form-control" onkeypress="return isNumberKeyPhone(event)">  
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <label>Celular:</label>
                                                            <input name="celular" id ="txtCelular" type="tel" class="form-control" onkeypress="return isNumberKeyPhone(event)">                                                             
                                                        </div> 
                                                        <div class="col-lg-6">
                                                            <label>Notas: </label>
                                                            <textarea name="notas" id="txtNotas" class="form-control" rows="3"></textarea>                                                       
                                                        </div> 
                                                        <div class="col-lg-6">                                                    
                                                            <label>Email:</label>                                                            
                                                            <input name="email" id ="txtEmail" name="email" class="form-control">
                                                        </div>
                                                        <div class="col-lg-6">  
                                                            <label>Sexo: </label>
                                                            <label class="radio-inline">
                                                                <input type="radio" name="sexo" id="opcionMasculino" value="M">Masculino
                                                            </label>
                                                            <label class="radio-inline">
                                                                <input type="radio" name="sexo" id="opcionFemenino" value="F">Femenino
                                                            </label>
                                                        </div>
                                                    </div>
                                                </fieldset>                                                  
                                            </form>
                                    </div>
                                </div>
                                <div class="panel-footer">
                                    <button id="btnFiliatorio" type="button" class="btn btn-primary">Guardar</button>
                                    <button id="btnCancelFiliatorio" type="button" class="btn btn-primary">Cancelar</button>
                                </div>
                            </div>
                            <div class="panel panel-default" id="anamnesis">
                                <div class="panel-heading">
                                    <h4>Anamnesis</h4>
                                </div>
                                <div class="panel-body">
                                    <div id="rowAnamnesis"  class="row">                                        
                                        <form id="formAnamnesis" role="form">
                                                <fieldset>                                                
                                                    <div class="form-group">
                                                        <div class="col-lg-6">
                                                            <label>Antecedentes Patologicos: </label>
                                                            <textarea name="patologicos" id="txtPatologicos" class="form-control" rows="3"></textarea>                                                       
                                                        </div> 
                                                        <div class="col-lg-6">
                                                            <label>R&iacute;tmo Menstrual: </label>
                                                            <textarea name="rm" id="txtRm" class="form-control" rows="3"></textarea>                                                       
                                                        </div>  
                                                        <div class="col-lg-6">
                                                            <label>H&aacute;bito Alimentario: </label>
                                                            <textarea name="alimentario" id="txtAlimentario" class="form-control" rows="3"></textarea>                                                       
                                                        </div> 
                                                        <div class="col-lg-6">
                                                            <label>Alergias: </label>
                                                            <textarea name="alergias" id="txtAlergias" class="form-control" rows="3"></textarea>                                                       
                                                        </div>                                                                                                          
                                                        <div class="col-lg-2">
                                                            <label>Actividad F&iacute;sica: </label>
                                                            <div class="radio">
                                                                <label>
                                                                    <input type="radio" name="fisica" id="opFisica1" value=0>Alta
                                                                </label>
                                                            </div>
                                                            <div class="radio">
                                                                <label>
                                                                   <input type="radio" name="fisica" id="opFisica2" value=1>Media
                                                                </label>
                                                            </div>
                                                            <div class="radio">
                                                                <label>
                                                                   <input type="radio" name="fisica" id="opFisica3" value=2>Baja
                                                                </label>
                                                            </div>
                                                            <div class="radio">
                                                                <label>
                                                                    <input type="radio" name="fisica" id="opFisica4" value=3>Nula
                                                                </label>
                                                            </div> 
                                                        </div>  
                                                        <div class="col-lg-2">
                                                            <label>Alcohol: </label>
                                                            <div class="radio">
                                                                <label>
                                                                    <input type="radio" name="alcohol" id="opAlcohol1" value=0>Alto
                                                                </label>
                                                            </div>
                                                            <div class="radio">
                                                                <label>
                                                                    <input type="radio" name="alcohol" id="opAlcohol2" value=1>Medio
                                                                </label>
                                                            </div>
                                                            <div class="radio">
                                                                <label>
                                                                    <input type="radio" name="alcohol" id="opAlcohol3" value=2>Bajo
                                                                </label>
                                                            </div>
                                                            <div class="radio">
                                                                <label>
                                                                    <input type="radio" name="alcohol" id="opAlcohol4" value=3>Abstemio
                                                                </label>
                                                            </div>
                                                        </div>   
                                                        <div class="col-lg-2">
                                                            <label>Fumador: </label>
                                                            <div class="radio">
                                                                <label>
                                                                    <input type="radio" name="tabaco" id="opTabaco1" value=0>No
                                                                </label>
                                                            </div>
                                                            <div class="radio">
                                                                <label>
                                                                    <input type="radio" name="tabaco" id="opTabaco2" value=1>Si
                                                                </label>
                                                            </div>
                                                        </div> 
                                                        <div class="col-lg-6">
                                                              <label>Sue&ntilde;o: (hh:mm)</label>
                                                            <input type="text" name="sueno" id ="txtSueno" class="form-control" onkeypress="return isNumberKeyTime(event)">
                                                        </div> 
                                                        <div class="col-lg-6">
                                                            <label>Observaciones: </label>
                                                            <textarea name="observaciones" id="txtObservaciones" class="form-control" rows="3"></textarea>                                                       
                                                        </div>
                                                    </div>
                                                </fieldset>
                                        </form>
                                    </div>
                                </div>
                                <div class="panel-footer">
                                    <button id="btnAnamnesis" type="button" class="btn btn-primary">Guardar</button>
                                    <button id="btnCancelAnamnesis" type="button" class="btn btn-primary">Cancelar</button>
                                </div>
                                
                            </div>  
                            <div class="panel panel-default" id="medidas">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <h4>Medidas (cm)</h4>
                                        </div>
                                        <div class="col-lg-6">
                                            <button id="nuevaMedida" type="button" class="btn btn-danger btn-outline col-lg-offset-10"><i class="fa fa-2x fa-plus"></i></button>                                    
                                        </div>
                                    </div>
                                </div>
                                <div class="panel-body">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="table-responsive">
                                                <table id="tablaMedidas" class="compact cell-border table-hover dt-head-left" width="100%" cellspacing="0">
                                                    <thead>
                                                        <tr>
                                                            <th>Fecha</th>
                                                            <th>Brazo</th>
                                                            <th>Busto</th>
                                                            <th>Cintura</th>
                                                            <th>Cadera Alta</th>
                                                            <th>Cadera Baja</th>
                                                            <th>Gluteos</th>
                                                            <th>Muslo Superior</th>
                                                            <th>Muslo Inferior</th>
                                                            <th>Rodilla</th>
                                                            <th>Pantorrilla</th>
                                                            <th>Tobillo</th>
                                                            <th></th>
                                                            <th></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody></tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="panel-footer">                                    
                                </div>                                 
                            </div>  
                            <div class="panel panel-default" id="tratamientos">
                                <div class="panel-heading">
                                    Tratamientos
                                </div>
                                <div class="panel-body">
                                    <div class="row">
                                        <table class="table table-hover" id="pendientes">
                                            <thead>
                                                <tr>
                                                    <th></th>
                                                    <th>Fecha</th>
                                                    <th>Descripci&oacute;n</th>
                                                    <th>Profesional</th>
                                                    <th>Intervenciones</th>
                                                </tr>
                                            </thead>
                                            <tbody id="tratBody"></tbody>
                                        </table>
                                    </div>
                                </div>                               
                            </div> 
                        </div>
                    </div>
                    <!-- Modal -->
                    <div class="modal fade" id="medidasModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content well well-lg">
                                <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                    <h2 class="modal-title" id="medidasModalLabel"></h2>
                                </div>                                        
                                <div class="modal-body">
                                    <div class="well well-sm">
                                        <form id="formMedidas" role="form">
                                            <fieldset>                                                
                                                <div class="form-group">
                                                    <div class="row">
                                                        <div class="col-md-12">   
                                                            <div class ="row">
                                                                <div class="col-md-6">
                                                                    <label>Fecha:</label>
                                                                    <div class="input-group date">
                                                                      <input id="fec_medida" name="fec_medida class="form-control input-append date" data-date-format="dd/mm/yyyy"><span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                                                                    </div>  
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-lg-6">   
                                                            <label>Brazo:</label>
                                                            <input name="brazo" id ="txtBrazo" class="form-control" onkeypress="return isNumberDecimal(event)">
                                                        </div>
                                                        <div class="col-lg-6">   
                                                            <label>Busto:</label>
                                                            <input name="busto" id ="txtBusto" class="form-control" onkeypress="return isNumberDecimal(event)">
                                                        </div>
                                                        <div class="col-lg-6">   
                                                            <label>Cintura:</label>
                                                            <input name="cintura" id ="txtCintura" class="form-control" onkeypress="return isNumberDecimal(event)">
                                                        </div>
                                                        <div class="col-lg-6">   
                                                            <label>Cadera Alta:</label>
                                                            <input name="caderaAlta" id ="txtCaderaAlta" class="form-control" onkeypress="return isNumberDecimal(event)">
                                                        </div>
                                                        <div class="col-lg-6">   
                                                            <label>Cadera Baja:</label>
                                                            <input name="caderaBaja" id ="txtCaderaBaja" class="form-control" onkeypress="return isNumberDecimal(event)">
                                                        </div>
                                                        <div class="col-lg-6">   
                                                            <label>Gluteos:</label>
                                                            <input name="gluteos" id ="txtGluteos" class="form-control" onkeypress="return isNumberDecimal(event)">
                                                        </div>
                                                        <div class="col-lg-6">   
                                                            <label>Muslo Superior:</label>
                                                            <input name="musloSuperior" id ="txtMusloSuperior" class="form-control" onkeypress="return isNumberDecimal(event)">
                                                        </div>
                                                        <div class="col-lg-6">   
                                                            <label>Muslo Inferior:</label>
                                                            <input name="musloInferior" id ="txtMusloInferior" class="form-control" onkeypress="return isNumberDecimal(event)">
                                                        </div>
                                                        <div class="col-lg-6">   
                                                            <label>Rodilla:</label>
                                                            <input name="rodilla" id ="txtRodilla" class="form-control" onkeypress="return isNumberDecimal(event)">
                                                        </div>
                                                        <div class="col-lg-6">   
                                                            <label>Pantorrilla:</label>
                                                            <input name="pantorrilla" id ="txtPantorrilla" class="form-control" onkeypress="return isNumberDecimal(event)">
                                                        </div>
                                                        <div class="col-lg-6">   
                                                            <label>Tobillo:</label>
                                                            <input name="tobillo" id ="txtTobillo" class="form-control" onkeypress="return isNumberDecimal(event)">
                                                        </div>
                                                    </div>
                                                </div>
                                            </fieldset>
                                        </form>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button id="btnMedida" type="button" class="btn btn-primary">Aceptar</button>
                                    <button id="btnCancelMedida" type="button" class="btn btn-primary" data-dismiss="modal">Cancelar</button>
                                </div>
                            </div>
                            <!-- /.modal-content -->
                        </div>
                        <!-- /.modal-dialog -->
                    </div>                        
                </div>
	</div>
    
</body>
        <script type="text/javascript" src="<?=base_url();?>js/DataTables-1.10.6/media/js/jquery.dataTables.js"></script>
	<script type="text/javascript" src="<?=base_url();?>js/DataTables-1.10.6/extensions/Responsive/js/dataTables.responsive.min.js"></script>
        <script type="text/javascript" src="<?=base_url();?>js/bootstrap3-dialog-master/dist/js/bootstrap-dialog.min.js"></script>       
        <script type="text/javascript" src="<?=base_url();?>js/bootstrap-datepicker-master/js/bootstrap-datepicker.js"></script>       
        <script type="text/javascript" src="<?=base_url();?>js/bootstrap-datepicker-master/dist/locales/bootstrap-datepicker.es.min.js"></script>   
        <script type="text/javascript" src="<?=base_url();?>application/views/histofiliatorio.js"></script>  
        <script type="text/javascript" src="<?=base_url();?>application/views/dataValidator.js"></script>  
        <script type="text/javascript" src="<?=base_url();?>application/views/histoanamnesis.js"></script>          
        <script type="text/javascript" src="<?=base_url();?>application/views/histomedidas.js"></script>          
        
        <script type="text/javascript">    
             var cambioFiliatorio = false;
             var cambioAnamnesis = false;
             var cambioMedida = false;
             var jsonFiliatorio = null;
             var jsonAnamnesis = null;
             var vSexo;
             var urlBase = "<?php echo base_url(); ?>";
             var idPacienteJs = 0;             
             var urlFotoPerfil = null;
             var urlFiliatorioRun = null;
             var urlMedidasRun = null;
             var urlAnamnesisRun = null;
             var valido_fecha = true;
             var valido_fecha_medida = true;
             var vFisica = null;
             var vAlcohol = null;
             var vTabaco = null;
             var tableMedidas = null;
             var validateDecimal = true;
             var idMedida = null;
             var tratamientos;
                       

            $(document).ready(function () { 
                                
                idPacienteJs =  <?php echo $idPaciente ;?>;                    
                
                cargarFiliatorio();
                cargarAnamnesis();
            //FORM FILIATORIO------------------------------------------
                $('input[name="sexo"]').change(function(){
                   //var genderValue = $(this).next('label').text()
                   vSexo = $(this).val();
                });                  
            
               $('#rowFiliatorio input').change(function() { 
                    if(cambioFiliatorio===false){
                        cambioFiliatorio = true;
//                        $("#btnCanelFiliatorio").removeClass("disabled");
//                        $("#btnFiliatorio").removeClass("disabled");
                    }    
               }); 
               $('#rowFiliatorio textarea').change(function() { 
                    if(cambioFiliatorio===false){
                        cambioFiliatorio = true;
//                        $("#btnCanelFiliatorio").removeClass("disabled");
//                        $("#btnFiliatorio").removeClass("disabled");
                    }    
               });   
               
                $('#fec_nac').change(function(){
                    valido_fecha = dateValidator($(this));
                    $('#formFiliatorio').jqxValidator('validateInput', '#fec_nac'); 
                });
               
                $('#fec_ingreso').change(function(){
                    valido_fecha = dateValidatorNN($(this));
                    $('#formFiliatorio').jqxValidator('validateInput', '#fec_ingreso'); 
                });
                
               $("#btnCancelFiliatorio").click(function() {                   
                    cargarFiliatorio();
                });

                $('#btnFiliatorio').on('click', function(){			
                    if(cambioFiliatorio){
                        $('#formFiliatorio').jqxValidator('validate');                        
                    }
                });                
            // FORM ANAMNESIS ---------------------------------------------------------   
                $('input[name="fisica"]').change(function(){
                   //var genderValue = $(this).next('label').text()
                   vFisica = $(this).val();
                });
                $('input[name="alcohol"]').change(function(){
                   //var genderValue = $(this).next('label').text()
                   vAlcohol = $(this).val();
                });                 
                $('input[name="tabaco"]').change(function(){
                   //var genderValue = $(this).next('label').text()
                   vTabaco = $(this).val();
                });                 
               $('#rowAnamnesis input').change(function() { 
                    if(cambioAnamnesis===false){
                        cambioAnamnesis = true;
                    }    
               }); 
               $('#rowAnamnesis textarea').change(function() { 
                    if(cambioAnamnesis===false){
                        cambioAnamnesis = true;
                    }    
               });
               
               $("#btnCancelAnamnesis").click(function() {                   
                   cargarAnamnesis();
                });

                $('#btnAnamnesis').on('click', function(){			
                    if(cambioAnamnesis){
                        if(idPacienteJs !==0){
                            $('#formAnamnesis').jqxValidator('validate');
                        }else{
                            BootstrapDialog.show({
                                type: BootstrapDialog.TYPE_DANGER,
                                title: 'Imposible guardar anamnesis.',
                                message: 'Se deben tener los datos filiatorios salvados primero.',
                                draggable: true,								
                                buttons: [{
                                            label: 'Ok',
                                            action: function(dialogRef){dialogRef.close();}
                                          }]
                            });
                        }
                    }
                });
                           
            //FORM MEDIDAS ------------------------------------------------------------
                tableMedidas = $('#tablaMedidas').DataTable( {
                        "sAjaxSource":urlBase + "histo/get_medidas/" + idPacienteJs,
                        "sAjaxDataProp": "",
                        "info": false,
                        language: {
                                    "sProcessing":     "Procesando...",
                                    "sZeroRecords":    "No se encontraron resultados",
                                    "sEmptyTable":     "No hay registros de medidas cargados"                                    
                                  },
                        "responsive": false,
                        "scrollY": 150,
                        "scrollX": 100,
                        "paging": false,
                        "bFilter": false,
                        "bSort": false,
                        "columns": [
                                    { "data": "fecha" },
                                    { "data": "brazo" },
                                    { "data": "busto" },
                                    { "data": "cintura" },
                                    { "data": "cadera_alta" },                                               
                                    { "data": "cadera_baja" },                                    
                                    { "data": "gluteos" },
                                    { "data": "muslo_superior" },
                                    { "data": "muslo_inferior" },
                                    { "data": "rodilla" },
                                    { "data": "pantorrilla" },
                                    { "data": "tobillo" },
                                    {
                                        data: null,
                                        className: "center",
                                        defaultContent: '<button type="button" class="editarMedida btn btn-primary btn-outline"><i class="fa fa-pencil"></i></button>'
                                    },
                                    {
                                        data: null,
                                        className: "center",
                                        defaultContent: '<button type="button" class="eliminarMedida btn btn-primary btn-outline"><i class="fa fa-trash-o"></i></button>'
                                    }                                            
                                ]                                                                                      
                    });   
                   $("#nuevaMedida").click(function() {
                        if(idPacienteJs !==0){
                                newMedida();                        
                                $("#medidasModal").modal();
                                $("#medidasModalLabel").html("Nueva Medida");
                        }else{
                            BootstrapDialog.show({
                                type: BootstrapDialog.TYPE_DANGER,
                                title: 'Imposible agregar medidas.',
                                message: 'Se deben tener los datos filiatorios salvados primero.',
                                draggable: true,								
                                buttons: [{
                                            label: 'Ok',
                                            action: function(dialogRef){dialogRef.close();}
                                          }]
                            });
                        }
                        
                    });     
                    $('#fec_medida').change(function(){
                        valido_fecha_medida = dateValidatorNN($(this));
                        $('#formMedidas').jqxValidator('validateInput', '#fec_medida'); 
                    });                    
                    $('#btnMedida').on('click', function(){			
                            if(cambioMedida){
                                $('#formMedidas').jqxValidator('validate');
                                tableMedidas.ajax.reload(null);
                            }
                    }); 
                    $('#formMedidas input').change(function() { 
                        if(cambioMedida===false){
                            cambioMedida = true;
                        }    
                    });  
                    //validar entrada de decimal punto(.) en las medidas
            //-------------------------------------------------------------------------
                    $('.input-group.date').datepicker({
                        format: "dd/mm/yyyy",
                        language: "es",
                        clearBtn: true,
                        autoclose: true,
                        startDate: '01/01/1900',
                        endDate: '01/01/5000'
                    });
		
         

                 function readURL(input) {

                    if (input.files && input.files[0]) {
                        var reader = new FileReader();

                        reader.onload = function (e) {
                                var dataUri = e.target.result;                              
                                $('#fotoPerfil').attr('src', dataUri);                                
                        };

                        reader.readAsDataURL(input.files[0]);
                        
                    }
                }
//                
//                $("#uploadFotoPerfil").change(function(){
//                    //readURL(this);  
//                    alert(this.files);
//                    $('#fotoPerfil').attr('src',this.value);
//                });                   
//                                       
//                     $.ajax({type:"GET",
//                        async: false,
//                        url: urlBase + "histo/load_tratamientos/"+idPacienteJs,
//                         error: function(err){
//                                     if(err.status == 200){
//                                         console.log('no hay error'); 
//                                     }else console.log('hay error '+err.status+err.);
//                                 },   
//                        success: function (data, status, xhr) {                              
//                            tratamientos = $.parseJSON(data);                            
//                        }
//                    }); 
                        tratamientos = $.get(urlBase+"histo/load_tratamientos/"+idPacienteJs, function() {})
                          .done(function() {
                          })
                          .fail(function(xhr, status, error) {
                                alert(xhr.responseText);
                          })
                          .always(function() {
                          });
                    
                //cargar la tabla de tratamientos
                var content;
                var interIds;
                $.each(tratamientos,function(key, value){
                     interIds = "";
                     content = "<tr>";
                     content =+"<td>"+value.fecha+"</td>";
                     content =+"<td>"+value.descrip_intervencion+"</td>";
                     content =+"<td>"+value.profesional+"</td>";
                     content =+"<td>";
                     $.each(value.intervenciones,function(key, inter){
                          if(interIds){
                              interIds =+",";
                           };
                        interIds =+ inter.id_intervencion;
                        content =+ "<span class='badge badge-pill badge-info'>"+inter.intervencion+"</span>"; 
                        content =+ "&nbsp;";
                     });
                     content =+"</td>";
                     content =+"<td class='idHisto' style='display:none;'>"+value.id+"</td>";
                     content =+"<td class='idProf' style='display:none;'>"+value.id_profesional+"</td>";
                     content =+"<td class='idsInter' style='display:none;'>"+interIds+"</td>";
                     content =+"</tr>";                    
                });
                if(!content){
                  content = "<div>No se registran tratamientos realizados</div>";  
                }
                $("#tratBody").append(content);
                
            });
        </script>	
</html>	
      