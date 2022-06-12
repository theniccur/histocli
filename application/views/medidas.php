<!DOCTYPE html>
<html>
    <body>
	<div id="wrapper">             
            <div id="page-wrapper">                    
                <div class="panel panel-default" id="medidas">
                    <div class="panel-heading">
                        <div class="row">
                            <div class="col-lg-6">
                                <h4><span id="medidasTitle"></span></h4>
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
                        <div class="row">
                            <div class="col-lg-4 col-lg-4 col-sm-4 col-xs-12">
                                <button id="nuevaMedida" type="button" class="btn btn-primary" >Agregar</button>
                                <button id="volver" type="button" class="btn btn-primary" >Volver</button>
                            </div>
                            <div class="col-lg-4 col-lg-4 col-sm-4 col-xs-12"></div>              
                        </div>
                    </div>                                 
                </div>                                 
            </div>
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
                                    <button id="btnMedida" type="button" class="btn btn-primary">Guardar</button>
                                    <button id="btnCancelMedida" type="button" class="btn btn-primary" data-dismiss="modal">Cancelar</button>
                                </div>
                            </div>
                            <!-- /.modal-content -->
                        </div>
                        <!-- /.modal-dialog -->
                    </div>  
        </div>
    </body>
        <script type="text/javascript" src="<?=base_url();?>js/bootstrap3-dialog-master/dist/js/bootstrap-dialog.min.js"></script>       
        <script type="text/javascript" src="<?=base_url();?>application/views/histomedidas.js"></script>  
        <script type="text/javascript" src="<?=base_url();?>application/views/dataValidator.js"></script> 
        <script type="text/javascript" src="<?=base_url();?>js/DataTables-1.10.6/media/js/jquery.dataTables.js"></script>
	<script type="text/javascript" src="<?=base_url();?>js/DataTables-1.10.6/extensions/Responsive/js/dataTables.responsive.min.js"></script>
        <link rel="stylesheet" href="<?=base_url();?>js/DataTables-1.10.6/media/css/jquery.dataTables.css" >
	<link rel="stylesheet" href="<?=base_url();?>js/DataTables-1.10.6/extensions/Responsive/css/dataTables.responsive.css" >             	
        
        <script type="text/javascript">             
             var urlBase = "<?php echo base_url(); ?>";
             var idPacienteJs = 0; 
             var idMedida; 
             $('#volver').on('click', function () {                
                    window.location.href = "<?php echo base_url().'fichapacientes';?>";
                });
            $(document).ready(function () { 
                idPacienteJs =  <?php echo $idPaciente ;?>;
                var nombre = "<?php echo $nombre;?>";  
                $("#medidasTitle").html("Medidas de "+nombre+ " (en cm)");
                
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
                                        defaultContent: '<button type="button" class="editarMedida btn btn-primary"><i class="fa fa-pencil"></i></button>'
                                    },
                                    {
                                        data: null,
                                        className: "center",
                                        defaultContent: '<button type="button" class="eliminarMedida btn btn-primary"><i class="fa fa-trash-o"></i></button>'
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
            });
        </script>	
</html>	
      