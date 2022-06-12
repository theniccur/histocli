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
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="panel panel-default" id="tratamientos">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <h4>Historia Clínica de <b><?php echo $paciente->nombre.' '.$paciente->apellido;?></b> </h4>
                                        </div>
                                    </div>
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
                                                </tr>
                                            </thead>
                                            <tbody id="tratBody"></tbody>
                                        </table>
                                    </div>
                                </div>  
                                <div class="panel-footer"> 
                                    <div class="row">
                                        <div class="col-lg-4 col-lg-4 col-sm-4 col-xs-12">
                                            <button id="nueva_historia" type="button" class="btn btn-primary" >Agregar</button>
                                            <button id="volver" type="button" class="btn btn-primary" >Volver</button>
                                        </div>
                                        <div class="col-lg-4 col-lg-4 col-sm-4 col-xs-12"></div>              
                                    </div>
                                </div>                            
                            </div> 
                        </div>
                    </div>                        
                </div>
	</div>
    
</body>
        <script type="text/javascript" src="<?=base_url();?>js/DataTables-1.10.6/media/js/jquery.dataTables.js"></script>
	<script type="text/javascript" src="<?=base_url();?>js/DataTables-1.10.6/extensions/Responsive/js/dataTables.responsive.min.js"></script>
        <script type="text/javascript" src="<?=base_url();?>js/bootstrap3-dialog-master/dist/js/bootstrap-dialog.min.js"></script>       

        <script type="text/javascript"> 
             var urlBase = "<?php echo base_url(); ?>";
             var idPacienteJs = 0; 
             var tratamientos;
                       
            $('#volver').on('click', function () {                
                    window.location.href = "<?php echo base_url().'fichapacientes';?>";
                });
                
            $(document).ready(function () { 
                                
                idPacienteJs =  <?php echo $idPaciente ;?>;                    
                                
                     $.ajax({type:"GET",
                        async: false,
                        url: urlBase + "histo/load_tratamientos/"+idPacienteJs,
                         error: function(err){
                                     if(err.status == 200){
                                         console.log('no hay error'); 
                                     }else console.log('hay error ');
                                 },   
                        success: function (data, status, xhr) {                              
                            tratamientos = $.parseJSON(data);                            
                        }
                    }); 
    
                //cargar la tabla de tratamientos
                var content;
                var interIds;
            
                
                //console.log('tratamientos ' + JSON.stringify(tratamientos) );
                
                $.each(tratamientos,function(key, value){                    
                     interIds = "";
                     content = "<tr>";
                     content += "<td>botones</td>";
                     content +="<td>"+value.fecha+"</td>";
                     content +="<td>"+value.descrip_intervencion+"</td>";
                     content +="<td>"+value.profesional+"</td>";                    
                     content +="<td class='idHisto' style='display:none;'>"+value.id+"</td>";
                     content +="<td class='idProf' style='display:none;'>"+value.id_profesional+"</td>";
                     content +="</tr>";                    
                });
                if(!content){
                  content = "<div>No se registran tratamientos realizados</div>";  
                }
                $("#tratBody").append(content);
                
            });
        </script>	
</html>	
      