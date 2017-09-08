 <!DOCTYPE html>
<html>
<head>
    
    <link rel="stylesheet" href="<?=base_url();?>js/DataTables-1.10.6/media/css/jquery.dataTables.css" >
    <link rel="stylesheet" href="<?=base_url();?>js/DataTables-1.10.6/extensions/Responsive/css/dataTables.responsive.css" >             	
    <link rel="stylesheet" href="<?=base_url();?>js/bootstrap3-dialog-master/dist/css/bootstrap-dialog.min.css" >              

    <script type="text/javascript" src="<?=base_url();?>js/DataTables-1.10.6/media/js/jquery.dataTables.js"></script>
    <script type="text/javascript" src="<?=base_url();?>js/DataTables-1.10.6/extensions/Responsive/js/dataTables.responsive.min.js"></script>
    <script src="<?=base_url();?>js/bootstrap3-dialog-master/dist/js/bootstrap-dialog.min.js"></script>   
        
    <script>    
        var urlBase = "<?php echo base_url(); ?>";    
        var urlTratDet;
        var idPacienteJs;
        var nombrePaciente;        
        $(document).ready(function() {
            idPacienteJs =  <?php echo $idPaciente;?>; 
            //console.log(idPacienteJs);
            nombrePaciente = "<?php echo $nombre.' '.$apellido;?>"; 
            //console.log(nombrePaciente);
            
            
            //-- TABLA TRATAMIENTOS PENDIENTES ----------------------------------------------------------------------------------------------------------------------------------------------------
            var dt = $('#pendientes').DataTable({                
                "sAjaxSource": urlBase + "tratamientos/load_pendientes/"+idPacienteJs, 
                "sAjaxDataProp": "",
                "info": false,
                "ordering": false,
                select: {
                    style:    'os',
                    selector: 'td:first-child'
                },
                language: {
                    "sProcessing":     "Procesando...",
                    "sZeroRecords":    "No se encontraron resultados",
                    "sEmptyTable":     "No hay registros" ,
                    "search": "_INPUT_",	
                    "searchPlaceholder": "Buscar..."													
                },
                "responsive": false,
                "scrollY": 150,     
                "paging": false,
                "columns": [
                   {
                       data:   null,
                       render: function ( data, type, row ) {
                           if ( type === 'display' ) {
                               return '<input type="checkbox" name="activo" class="inputPendientes">';
                           }
                           return data;
                       }
                   },
                 
                   { "data": "profesional" },
                   { "data": "turno" }
                ]
                });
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
                  
            $('#pendientes').on( 'change', 'input.inputPendientes', function () {
                    if(this.checked){
                        $(this).parent().parent().addClass('selected');
                    }else $(this).parent().parent().removeClass('selected');
                } ); 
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
            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12"></div>
            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">   
                <div class="panel panel-default" id="fichaTabla">
                    <div class="panel-heading">
                        <h4>Tratamientos pendientes de <b><?php echo $nombre.' '.$apellido;?></b> </h4>
                    </div>
                    <div class="panel-body">
                        <!--En esta parte de la pantalla mostrar una tabla con los tratamientos pendientes. Los campos seran:
                            <b>intervenci&oacute;n, sesi&oacute;n </b>y <b>turno</b>
                            Cuando se presione un boton de <b>"agregar"</b> de paquete o intervencion se debera mostrar un popup emergente por unos segundos con fade aclarando lo que se agrega y la cantidad de
                            sesiones que lleva agragadas. Los registros deben tener checkbox.
                            Debajo de la tabla estaran los botones <b>"turno", "agregar historia clinica"</b>. Estos botones trabajaran con los registros seleccinados de esta tabla
                            Si se oprime un boton y no hay nada seleccionado, mostrar msg de error.
                            El boton turno direccionara a agenda llevando un array con las intervenciones seleccionadas. La agenda debera ir consumiendo la lista del array segun
                            se vallan asignado el/los turnos. Una vez consumida toda la lista y habiendo oprimido el boton <b>confirmar turno</b> se regresara a esta pantalla denuevo
                            y se refrescara la tabla.
                            La tabla muestra solo los tratamientos pendientes, por lo cual si se ingresa al boton <b>"agregar historia clinica"</b> se eliminaran de la tabla los registros 
                            previamente seleccionados                           
                        -->
                        <div>
                            <table id="pendientes" class="display" cellspacing="0" width="100%">
                                <thead>
                                    <tr>
                                        <th></th>                                        
                                        <th>Profesional</th>
                                        <th>Turno</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>                        
                    </div>
                    <div class="panel-footer"> 
                        <div class="row">
                            <div class="col-lg-4 col-lg-4 col-sm-4 col-xs-12">
                                <button id="nuevo_tratamiento" type="button" class="btn btn-primary" >Agregar</button>
                            </div>
                            <div class="col-lg-4 col-lg-4 col-sm-4 col-xs-12"></div>
                            <div class="col-lg-4 col-lg-4 col-sm-4 col-xs-12">
                                <button id="eliminar" type="button" class="btn btn-primary">Eliminar</button>
                                <button id="hc" type="button" class="btn btn-primary">HC</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12"></div>  
        </div>
    </div>
</body>
</html>	
      