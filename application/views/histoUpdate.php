<!DOCTYPE html>
<html>
    <body>
	<div id="wrapper">             
            <div id="page-wrapper">                    
                <div class="panel panel-default" id="anamnesis">
                    <div class="panel-heading">
                        <h4><span id="histoTitle"></span></h4>
                    </div>
                    <div class="panel-body">
                        <div id="rowHisto"  class="row">                                        
                            <form id="formHisto" role="form">
                                    <fieldset>                                                
                                        <div class="form-group">
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                <label>Fecha:</label>
                                                <div class="input-group date">
                                                    <input id="fecha" name="fecha" class="form-control input-append date" data-date-format="dd/mm/yyyy"><span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                <label>Profesional:</label>
                                                <select id="profesional" class="form-control selectpicker" data-live-search="true" title="Seleccione un Profesional..." data-width="70%">                                        
                                                </select>
                                            </div> 
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                <label>Intervenci&oacute;n:</label>
                                                <select id="intervencion" class="form-control selectpicker" data-live-search="true" title="Seleccione intervenci&oacute;n..." multiple data-selected-text-format="count > 2" data-size="10" data-width="70%">                                        
                                                </select>
                                            </div> 
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                <label>Descripci&oacute;n Preliminar: </label>
                                                <textarea name="preliminar" id="txtPreliminar" class="form-control" rows="3"></textarea>                                                       
                                            </div> 
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                <label>Descripci&oacute;n Tratamiento: </label>
                                                <textarea name="tratamiento" id="txtTratamiento" class="form-control" rows="3"></textarea>                                                       
                                            </div>
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                <label>Diagn&oacute;stico: </label>
                                                <textarea name="diagnostico" id="txtDiagnostico" class="form-control" rows="3"></textarea>                                                       
                                            </div>                                            
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                  <label>Medicamentos</label>
                                                <textarea name="medicamentos" id="txtMedicamentos" class="form-control" rows="3"></textarea>                                                       
                                            </div>
                                        </div>
                                    </fieldset>
                            </form>
                        </div>
                    </div>
                    <div class="panel-footer">
                        <button id="btnGuardarHisto" type="button" class="btn btn-primary">Guardar</button>
                        <button id="btnCancelHisto" type="button" class="btn btn-primary">Cancelar</button>
                    </div>                                
                </div>                 
            </div>
        </div>
    </body>
        <script type="text/javascript" src="<?=base_url();?>js/bootstrap3-dialog-master/dist/js/bootstrap-dialog.min.js"></script>       
        <script type="text/javascript" src="<?=base_url();?>application/views/histoUpdate.js"></script>  
      
        <script type="text/javascript">    
            var cambioHisto = false;
            var jsonHisto = null;
            var urlBase = "<?php echo base_url(); ?>";
            var idPacienteJs = 0;  
            var urlHistoRun = null;             
            var nombre = "<?php echo $nombre;?>";     
            var apellido = "<?php echo $apellido;?>";    
            var modo = "<?php echo $modo;?>";

            $("#formHisto").jqxValidator({

                    hintType: 'label',
                    animationDuration: 500,  
                    //aca agregar una rule para validar de que se haya ingresado un paciente..eu el idPaciente !=null
                    onSuccess: function(){
                        var parametros = { 
                            "idPaciente" :idPacienteJs ,
                            "fecha" :  $("#fecha").val(),
                            "profesional" : $("#profesional").val(),
                            "intervencion" : $("#intervencion").val(),
                            "preliminar" : $("#txtPreliminar").val().trim(),
                            "tratamiento" : $("#txtTratamiento").val().trim(),
                            "diagnostico" : $("#txtDiagnostico").val().trim(),
                            "medicamentos" : $("#txtMedicamentos").val().trim()
                        };                                    
                        $.ajax({
                            type: "POST",
                            dataType: "json",
                            url: urlHistoRun,
                            data: parametros,
                            success:  function (data) {                                    
                                if(!data.valido){
                                    //idPacienteJs = 0;
                                    cargarHisto();
                                    BootstrapDialog.show({
                                            type: BootstrapDialog.TYPE_DANGER,
                                            title: 'Error!!',
                                            message: 'Los cambios no pudieron ser salvados',
                                            draggable: true,								
                                            buttons: [{
                                                        label: 'Ok',
                                                        action: function(dialogRef){dialogRef.close();}
                                                      }]
                                    });
                                }else{                                   
                                    cambioHisto = false;
                                    cargarHisto();
                                    BootstrapDialog.show({
                                            onshown: function(dialogRef){
                                                            setTimeout(function(){
                                                            dialogRef.close();
                                                            }, 2000);
                                                    },
                                            onhide: function(dialogRefh){
                                                window.location = urlBase+'histo/load_histo/'+idPacienteJs;
                                            },
                                            type: BootstrapDialog.TYPE_SUCCESS,
                                            title: 'Informaci&oacute;n',
                                            message: 'Los cambios fueron salvados satisfactoriamente',
                                            draggable: true,								
                                            buttons: [{
                                                        label: 'Ok',
                                                        action: function(dialogRef){dialogRef.close();}
                                                    }]
                                    });                                                                															   
                                }
                           }
                        });
                  }                                
                }); 
             
            $(document).ready(function () {
                switch(modo) {
                    case 'alta':
                        urlHistoRun = urlBase + '/histo/addHisto'; 
                        break;
                    case 'altaTrat':
                        urlHistoRun = urlBase + '/histo/addTratHisto'; 
                        break;
                    case 'mod':
                        urlHistoRun = urlBase + '/histo/modHisto'; 
                        break;
                    default:
                        urlHistoRun = '';
                }
                            
                $("#histoTitle").html("Historia clínica de "+ nombre+" "+apellido);
                idPacienteJs =  <?php echo $idPaciente ;?>;  
                cargarHisto();
            // FORM HISTO ---------------------------------------------------------                                    
               $('#rowHisto input').change(function() { 
                    if(cambioHisto===false){
                        cambioHisto = true;
                    }    
               }); 
               $('#rowHisto textarea').change(function() { 
                    if(cambioHisto===false){
                        cambioHisto = true;
                    }    
               });
               
               $("#btnCancelHisto").click(function() {  
                   cargarHisto();
                   window.history.back();
                });

                $('#btnGuardarHisto').on('click', function(){			
                    if(cambioHisto){
                        $('#formHisto').jqxValidator('validate');                       
                    }
                });               
            });
        </script>	
</html>	
      