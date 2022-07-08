<!DOCTYPE html>
<html>
    <body>
	<div id="wrapper">             
            <div id="page-wrapper">                    
                <div class="panel panel-default" id="anamnesis">
                    <div class="panel-heading">
                        <h4><span id="histoTitle">Historia clínica de <?php echo $nombre;?>  <?php echo $apellido;?></span></h4>
                    </div>
                    <div class="panel-body">
                        <div id="rowHisto"  class="row">                                        
                            <form id="formHisto" role="form">
                                    <fieldset>                                                
                                        <div class="form-group">
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                <label>* Fecha:</label>
                                                <div class="input-group date">
                                                    <input id="fecha" name="fecha" class="form-control input-append date" data-date-format="dd/mm/yyyy"><span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                <label>* Profesional:</label>
                                                <select id="profesional" class="form-control selectpicker" data-live-search="true" title="Seleccione un Profesional..." data-width="70%">                                        
                                                </select>
                                            </div>  
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                <label>* Descripci&oacute;n Intervenci&oacute;n: </label>
                                                <textarea name="intervencion" id="txtIntervencion" class="form-control" rows="3"></textarea>                                                       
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
                                                  <label>Medicamentos:</label>
                                                <textarea name="medicamentos" id="txtMedicamentos" class="form-control" rows="3"></textarea>                                                       
                                            </div>
                                        </div>
                                    </fieldset>
                            </form>
                        </div>
                        (* campos obligatorios)
                    </div>
                    <div class="panel-footer">
                        <button id="btnGuardarHisto" type="button" class="btn btn-primary">Guardar</button>
                        <button id="btnCancelHisto" type="button" class="btn btn-primary">Cancelar</button>
                    </div>                                
                </div>                 
            </div>
        </div>
    </body>
    <head>
        <script type="text/javascript" src="<?=base_url();?>js/bootstrap3-dialog-master/dist/js/bootstrap-dialog.min.js"></script>       
        <script type="text/javascript" src="<?=base_url();?>application/views/dataValidator.js"></script>  
        <script type="text/javascript" src="<?=base_url();?>js/bootstrap-datepicker-master/js/bootstrap-datepicker.js"></script>       

        <script type="text/javascript">    
            var cambioHisto = false;
            var jsonHisto = null;
            var urlBase = "<?php echo base_url(); ?>";
            var idPacienteJs = 0;  
            var urlHistoRun = null;             
            var nombre = "<?php echo $nombre;?>";     
            var apellido = "<?php echo $apellido;?>";    
            var modo = "<?php echo $modo;?>";
            var idHisto = null;
          
            $(document).ready(function () {
                 //Obtener lista de profesionales ajax
                 $.ajax({
                        async: false,
                        url: "<?=base_url();?>tratamientos/load_profesionales",
                        success: function (data, status, xhr) {
                            profesionales = $.parseJSON(data);                            
                        }
                    });               
                //cargar la lista de profesinales
                $("#profesional").append('<option value="0">Seleccione...</option>');
                $.each(profesionales,function(key, value){
                    $("#profesional").append('<option value=' + value.idProf + '>' + value.nombre + '</option>');
                });

                $('.input-group.date').datepicker({
                        format: "dd/mm/yyyy",
                        language: "es",
                        clearBtn: true,
                        autoclose: true,
                        startDate: '01/01/1900',
                        endDate: '01/01/5000'
                    });

            $("#formHisto").jqxValidator({
                    hintType: 'label',
                    animationDuration: 500,  
                    rules: [
                            {input: '#fecha', 
                            message: 'Fecha Incorrecta!', 
                            action: 'keyup, blur', 
                                rule: function(input, commit){  
                                    var valid = dateValidatorNN($('#fecha'));
                                     return valid;
                                }
                            },
                            {input: '#fecha', 
                                message: 'Debe ingresar una fecha!', 
                                action: 'keyup, blur', 
                                rule: 'required' },
                            {input: '#profesional', 
                                message: 'Debe ingresar una profesional!', 
                                action: 'keyup, blur', 
                                rule: function(input,commit){
                                    if ($("#profesional").val()!= 0){
                                         return true;
                                    }else return false;
                                } 
                            },
                            {input: '#txtIntervencion', 
                                message: 'Debe ingresar un valor', 
                                action: 'keyup, blur', 
                                rule: 'required'}
                    ] ,
                    onSuccess: function(){
                        var parametros = {
                            "idHisto": idHisto,
                            "idPaciente" :idPacienteJs ,
                            "fecha" :  $("#fecha").val(),
                            "profesional" : $("#profesional").val(),
                            "tratamiento" : $("#txtTratamiento").val().trim(),
                            "diagnostico" : $("#txtDiagnostico").val().trim(),
                            "medicamentos" : $("#txtMedicamentos").val().trim(),
                            "intervencion" : $("#txtIntervencion").val().trim()                           
                        }; 
                        $.ajax({
                            type: "POST",
                            dataType: "json",
                            url: urlHistoRun,
                            data: parametros,                            
                            success:  function (data) {                                    
                                if(!data.valido){
                                    //idPacienteJs = 0;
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
                                    BootstrapDialog.show({
                                            onshown: function(dialogRef){
                                                            setTimeout(function(){
                                                            dialogRef.close();
                                                            }, 2000);
                                                    },
                                            onhide: function(dialogRefh){
                                                location.replace(document.referrer); //haciendo así hace el back con el refresco de la pantalla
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
                           },
                           error: function(xhr,status,error){
                                console.log(error);
                            }
                        });
                  },
                  onError: function (){
                      console.log("hay error onError");
                  }                                
                }); 
             
                switch(modo) {
                    case 'alta':
                        urlHistoRun = urlBase + 'histo/add_histo'; 
                        var today = new Date();
                        var dd = String(today.getDate()).padStart(2, '0');
                        var mm = String(today.getMonth() + 1).padStart(2, '0'); //January is 0!
                        var yyyy = today.getFullYear();
                        today = dd + '/' + mm + '/' + yyyy;
                        $('#fecha').val(today);
                        break;
                    case 'edit':
                        urlHistoRun = urlBase + 'histo/update_histo'; 
                        poner todo esto en un ajax
                        idHisto = "<?php echo $idHisto;?>";
                        $("#fecha").val("<?php echo $fecha;?>";),
                        $("#profesional").val("<?php echo $id_profesional;?>";),
                        $("#txtTratamiento").val("<?php echo $tratamiento;?>";),
                        $("#txtDiagnostico").val("<?php echo $diagnostico;?>";),
                        $("#txtMedicamentos").val("<?php echo $medicacion;?>";),
                        $("#txtIntervencion").val("<?php echo $descrip_intervencion;?>";),
                        break;
                    default:
                        urlHistoRun = '';
                }
                            
                idPacienteJs =  <?php echo $idPaciente ;?>;  
            // FORM HISTO ---------------------------------------------------------                                    
              
               $("#btnCancelHisto").click(function() {  
                   window.history.back();
                });

                $('#btnGuardarHisto').on('click', function(){	
                    if(modo=='alta'){
                        $('#formHisto').jqxValidator('validate');                       
                    }else{
                        if($("#txtIntervencion").val().trim() != "<?php echo $descrip_intervencion;?>"; ||
                           $("#txtMedicamentos").val().trim() != "<?php echo $medicacion;?>"; ||
                           $("#txtDiagnostico").val().trim() != "<?php echo $diagnostico;?>"; ||
                           $("#txtTratamiento").val().trim() != "<?php echo $tratamiento;?>"; ||
                           $("#profesional").val() != "<?php echo $id_profesional;?>";
                           $("#fecha").val() != "<?php echo $fecha;?>";
                        ){
                            $('#formHisto').jqxValidator('validate'); 
                        }
                    }
                    //else comprobar si los campos fueron modificados 
                });     
                         
            });
        </script>	
    </head>
</html>	
      