 <!DOCTYPE html>
<html>
<head>
    
    <link rel="stylesheet" href="<?=base_url();?>js/bootstrap3-dialog-master/dist/css/bootstrap-dialog.min.css" >              

    <script type="text/javascript" src="<?=base_url();?>js/DataTables-1.10.6/media/js/jquery.dataTables.js"></script>
    <script src="<?=base_url();?>js/bootstrap3-dialog-master/dist/js/bootstrap-dialog.min.js"></script>   
         
    <script>    
        var urlBase = "<?php echo base_url(); ?>";          
        var idPacienteJs;
        var nombrePaciente;        
        $(document).ready(function() {
            idPacienteJs =  <?php echo $paciente->idPaciente;?>; 
            //console.log(idPacienteJs);
            nombrePaciente = "<?php echo $paciente->nombre.' '.$paciente->apellido;?>"; 
            //console.log(nombrePaciente);
                //FIN TABLA TRATAMIENTOS PENDIENTES ------------------------  
                //          
                 $('#eliminar').on('click', function(){  
                    var vpendientes = new Array();
                    var tabla = $('#pendientes').DataTable();   
                    var i=0;
                    tabla.rows('.selected').every( function ( rowIdx, tableLoop, rowLoop ) {
                        i = i + 1;
                        var data = this.data();
                           vpendientes.push(data.id);                                                
                    });
                    var vmensaje;
                    if(i>1){
                        vmensaje = "Confirma eliminar los tratamientos seleccionados?";
                    }else if(i==1){
                        vmensaje = "Confirma eliminar el tratamiento seleccionado?";
                    }else{
                        BootstrapDialog.show({
                            type:BootstrapDialog.TYPE_INFO,
                            title: 'Atenci&oacute;n!',
                            message:'No ha seleccionado ning&uacute;n tratamiento para eliminar.'
                        });
                    }
                    if(vmensaje){                        
                        BootstrapDialog.show({
                                type: BootstrapDialog.TYPE_WARNING,
                                title: 'Atenci&oacute;n!!',
                                message: vmensaje,
                                draggable: true,								
                                buttons: [{
                                            label: 'Si',
                                            action: function(dialogRef){   
                                                    var url = urlBase + "tratamientos/eliminar_tratamientos_paciente/"+idPacienteJs; 
                                                    var parametros = {"data":vpendientes};
                                                    $.ajax({
                                                            type: "POST",
                                                            dataType: "json",
                                                            url: url,
                                                            data: parametros,
                                                            error: function(err){
                                                                      if(err.status == 200){
                                                                          console.log('no hay error');
                                                                          tabla.ajax.reload(null);
                                                                      }else console.log('hay error');
                                                                  },                          
                                                            success:  function (data) {
                                                                if(!data.valido){
                                                                  BootstrapDialog.show({
                                                                            type: BootstrapDialog.TYPE_DANGER,
                                                                            title: 'Error!!',
                                                                            message: 'No se pudo eliminar el tratamiento',
                                                                            draggable: true,								
                                                                            buttons: [{
                                                                                        label: 'Ok',
                                                                                        action: function(dialogRef){dialogRef.close();}
                                                                                      }]
                                                                    });  
                                                                }else{
                                                                    tabla.ajax.reload(null);
                                                                }                                                            
                                                            }
                                                    });
                                                    dialogRef.close();
                                                }
                                          },
                                          {
                                            label: 'No',
                                            action: function(dialogRef){dialogRef.close();}
                                          }
                                      ]
                        });
                    };
                });
                

                $('#nuevo_tratamiento').on('click', function(){  
                   var arrayPaciente = {"id":idPacienteJs,"nombre":nombrePaciente}; 
                   var url = urlBase + "tratamientos/asignarCI";
                  $.ajax({type: "POST",
                          url: url,
                          data: arrayPaciente,
                          success: function(data){
                                window.location.href = "<?php echo base_url().'tratamientos/asignar/';?>"+data.clave_random;
                               },
                          dataType: "json"
                      });
                  }); 
        });
    </script>	
</head>
<style>
    div.container { max-width: 1200px }
    button{
        min-width: 100px;
        max-width: 150px;
    }
</style>
<body>
    <div id="wrapper">
        <div id="page-wrapper">
            <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12"></div>
            <div class="col-lg-9 col-md-9 col-sm-9 col-xs-12">   
                <div class="panel panel-default" id="fichaTabla">
                    <div class="panel-heading">
                        <h4>Tratamientos pendientes de <b><?php echo $paciente->nombre.' '.$paciente->apellido;?></b> </h4>
                    </div>
                    <div class="panel-body">
                        <div>
                            <table class="table table-hover" id="pendientes">
                                <thead>
                                  <tr>
                                    <th></th>
                                    <th>Profesional</th>
                                    <th>Turno</th>
                                    <th>Descripcion</th>
                                    <th>Intervenciones</th>
                                  </tr>
                                </thead>
                                <tbody>
                                   <?php
                                   foreach ($pendientes as $value) {
                                       if($value->estado == "warning"){
                                        echo "<tr class='danger'>";   
                                       }else{ 
                                        echo "<tr>";
                                       }
                                        echo    "<td> "
                                       . "               <button type='button' class='historia btn btn-outline' data-toggle='tooltip' title='Historia clínica'><i class='fa fa-hospital-o fa-lg' style='color:#286090'></i></button>"
                                       . "               <button type='button' class='eliminar btn btn-outline' data-toggle='tooltip' title='Eliminar'><i class='fa fa-trash-o fa-lg' style='color:#286090'></i></button>"
                                       . "               <button type='button' class='editar btn btn-outline' data-toggle='tooltip' title='Editar'><i class='fa fa-pencil-square-o fa-lg' style='color:#286090'></i></button>"
                                       . "       </td>";
                                        echo    "<td>".$value->profesional ."</td>"    ;
                                        echo    "<td>".$value->turno."</td>";
                                        echo    "<td>".$value->descripcion."</td>";
                                        echo    "<td class='idTrat' style='display:none;'>".$value->id."</td>";
                                        echo    "<td>";
                                            foreach($value->intervenciones as $inter){
                                                echo "<span class='badge badge-pill badge-info'>".$inter->intervencion."</span>";                                                
                                                echo "&nbsp;";
                                            }                                            
                                        echo    "</td>";
                                        echo "</tr>";
                                    } 
                                   ?>
                                </tbody>
                            </table>
                        </div>                        
                    </div>
                    <div class="panel-footer"> 
                        <div class="row">
                            <div class="col-lg-4 col-lg-4 col-sm-4 col-xs-12">
                                <button id="nuevo_tratamiento" type="button" class="btn btn-primary" >Agregar</button>
                            </div>
                            <div class="col-lg-4 col-lg-4 col-sm-4 col-xs-12"></div>              
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12"></div>  
        </div>
    </div>
</body>
<script>
  $('#pendientes tbody').on( 'click', 'button.eliminar', function (e) { 
      
    alert('id '+$(this).closest('tr').children('td.idTrat').text());    
        alert(rowData['id']);   
     }); 
</script>
</html>	
      