<!DOCTYPE html>
<html>
    <head>
        <link rel="stylesheet" href="<?= base_url(); ?>js/bootstrap-datetimepicker-4.17.47/build/css/bootstrap-datetimepicker.min.css" >   
        <link rel="stylesheet" href="<?= base_url(); ?>js/bootstrap-datetimepicker-4.17.47/build/css/bootstrap-datetimepicker.min.css" >   
        
        <script src="<?= base_url(); ?>js/moment-master/moment.js"></script>   
        <script src="<?= base_url(); ?>js/bootstrap-datetimepicker-4.17.47/build/js/bootstrap-datetimepicker.min.js"></script>   
        <script type="text/javascript" src="<?=base_url();?>application/views/histomedidas.js"></script>  
      
        <script>
            var urlBase = "<?php echo base_url(); ?>";
 
            $(document).ready(function () {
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
                    $('#cancelar').on('click', function () {                
                        parent.history.back();
                    });
            
            });
        </script>	
    </head>
    <style>
        div.container { max-width: 1200px }

    </style>
    <body>
        <div id="wrapper">
            <div id="page-wrapper">
                <div class="col-lg-1 col-md-1 col-sm-1"></div>
                <div class="col-lg-10 col-md-10 col-sm-10 col-xs-12">                       
                    <div class="panel panel-default" id="fichaTabla">
                        <div class="panel-heading">
                            <h4 id="medidasModalLabel"></h4>
                        </div>
                        <div class="panel-body"> 
                            <div class="form-group row">
                               <!--<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">-->
                               <div class="col-md-6">
                                    <label>Fecha:</label>
                                    <div class="input-group date">
                                      <input id="fec_medida" name="fec_medida class="form-control input-append date" data-date-format="dd/mm/yyyy"><span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                                    </div>  
                                </div>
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
                        <div class="panel-footer"> 
                            <div>
                                <button id="btnMedida" type="button" class="btn btn-primary">Guardar</button>
                                <button id="cancelar" type="button" class="btn btn-primary" >Cancelar</button>
                            </div>
                        </div>
                    </div>                      
                </div>
                <div class="col-lg-1 col-md-1 col-sm-1"></div> 
            </div>
        </div>
    </body>
</html>	
