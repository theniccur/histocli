 <!DOCTYPE html>
<html>
<head>

    <link rel="stylesheet" href="<?=base_url();?>css/tratamientos.css" >
    <link rel="stylesheet" href="<?=base_url();?>js/DataTables-1.10.6/media/css/jquery.dataTables.css" >
    <link rel="stylesheet" href="<?=base_url();?>js/DataTables-1.10.6/extensions/Responsive/css/dataTables.responsive.css" >             	
    <link rel="stylesheet" href="<?=base_url();?>js/bootstrap3-dialog-master/dist/css/bootstrap-dialog.min.css" >              

    <script type="text/javascript" src="<?=base_url();?>js/DataTables-1.10.6/media/js/jquery.dataTables.js"></script>
    <script type="text/javascript" src="<?=base_url();?>js/DataTables-1.10.6/extensions/Responsive/js/dataTables.responsive.min.js"></script>
    <script src="<?=base_url();?>js/bootstrap3-dialog-master/dist/js/bootstrap-dialog.min.js"></script>   
        
    <script>    
        var urlBase = "<?php echo base_url(); ?>";    
        var urlTratDet;
        $(document).ready(function() {

            //-- TRATAMIENTOS ----------------------------------------------------------------------------------------------------------------------------------------------------
			
            var dt = $('#tratamientos').DataTable({                
                "sAjaxSource": urlBase + "tratamientos/load_tratamientos", 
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
                               return '<input type="checkbox" name="activo" class="editor-active">';
                           }
                           return data;
                           },
                       className: "dt-body-center"
                   },
                   { "data": "nombre" }
                ]
                });
                
                $('#nuevo_tratamiento').on('click', function(){                                               
                   var data = dt.rows('.selected').data();                   
                     for (var key in data) {
                         var obj = data[key];
                         console.log(obj.id+" "+obj.nombre);
                     }                       
                });
                $('#tratamientos').on( 'change', 'input.editor-active', function () {
                    if(this.checked){
                        $(this).parent().parent().addClass('selected');
                    }else $(this).parent().parent().removeClass('selected');
                } );     
               $('#trat_det').DataTable( {                
//                    "sAjaxSource": urlTratDet, 
                    "sAjaxDataProp": "",
                    "info": false,
                    "searching": false,
                    "ordering": false,
                    language: {
                                "sProcessing":     "Procesando...",
                                "sZeroRecords":    "No se encontraron resultados",
                                "sEmptyTable":     "No hay registros",
                                "search": "_INPUT_",
                                "searchPlaceholder": "Buscar..."						
                                }, 						 
                    "responsive": false,
                    "scrollY": 150,     
                    "paging": false,
                    "columns": [                    
                        { "data": "nombre" },
                        { "data": "sesiones" }
                    ]
                });
                $('#tratamientos tbody').on( 'click', 'td:not(:first-child)', function (e) {                    
                        e.preventDefault();                              
                        var tabla = $('#tratamientos').DataTable();
                        //var parentRow = $(this).parent().parent().parent().parent();  
                        var parentRow = $(this).parent();
                        var rowData = tabla.row( parentRow ).data();

                        var rowJson = JSON.stringify(rowData);

                        urlTratDet = "<?=base_url();?>tratamientos/load_tratamiento_det/"+rowData['id'];
                       
                        $('#trat_det').DataTable().ajax.url(urlTratDet);
                        $('#trat_det').DataTable().ajax.reload(null);
                        $('#tratDetalle').html(rowData["descripcion"]);
                        $("#tratInfo").modal();
                        $("#myModalLabel").html(rowData["nombre"]);
                });                            
                            
            //-- TRATAMIENTOS  fin-------------------------------------------------------------------------------------------------------------------------------------------------       
          
            var dt_det = $('#intervenciones').DataTable( {
                "sAjaxSource": "<?=base_url();?>intervenciones/load_intervenciones", 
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
                               return '<input type="checkbox" name="activo" class="editor-active">';
                           }
                           return data;
                           },
                       className: "dt-body-center"
                    },
                    { "data": "nombre" }
                    ]
            });
            $('#intervenciones').on( 'change', 'input.editor-active', function () {
                if(this.checked){
                    $(this).parent().parent().addClass('selected');
                }else $(this).parent().parent().removeClass('selected');
            } );
                
            $('#altas').on('click', function(){
                var url = "<?php echo base_url().'histo/new_histo';?>";
                $(location).attr('href',url); 
            });					
            //--Mostrar intervenciones------------------------------------------------------------------------------------------------
//              $('#tratamientos tbody').on( 'click', 'tr', function () {                  
//                  dt.$('tr.selected').removeClass('selected');
//                  $(this).addClass('selected');
//                  var aPos = $('#tratamientos').dataTable().fnGetPosition(this);
//                  var aData = $('#tratamientos').dataTable().fnGetData();
//                  cabecera_id = aData[aPos].id;
//                  $('#composicion_nombre').html('('+aData[aPos].nombre+')');
//                  dt_det.ajax.reload(null);					
//              } );			
            //--------------------------------------------------------------------------------------------------------------------------------						
            //-- COMPOSICION DE TRATAMIENTOS   fin-----------------------------------------------------------------------------------------------------------
			
        });
    </script>	
</head>
<style>
    div.container { max-width: 1200px }
    .modal-dialog {
        max-width: 400px;
    } 
</style>
<body>
    <div id="wrapper">
        <div id="page-wrapper">
            <div class="col-lg-12">
                <div class="panel panel-default" id="fichaTabla">
                    <div class="panel-heading">
                        <h3>Tratamientos </h3>
                    </div>
                    <div class="panel-body">
                        <!--<div class="col-lg-2 col-sm-2 col-md-2 col-xs-12"></div> -->
                        <div class="col-lg-3 col-sm-3 col-md-3 col-xs-12">
                            <div class="table-responsive">
                                <div class='well well-sm'>
                                    <h4>Paquetes</h4>
                                </div>
                                <table id="tratamientos" class="display" cellspacing="0" width="100%">
                                    <thead>
                                        <tr>
                                            <th></th>                                                
                                            <th></th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>                          
                        <div class="col-lg-3 col-sm-3 col-md-3 col-xs-12">
                            <div class="table-responsive">
                                <div class='well well-sm'>
                                    <h4>Intervenciones</span>
                                    </h4>
                                </div>
                                <table id="intervenciones" class="display" cellspacing="0" width="100%">
                                    <thead>
                                        <tr>
                                            <th></th> 
                                            <th></th> 
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>
                        <div class="col-lg-6 col-sm-6 col-md-6 col-xs-12">En esta parte de la pantalla mostrar una tabla con los tratamientos pendientes. Los campos seran:
                            <b>intervencion</b> y <b> turno </b>
                            Cuando se presione un boton de <b>"agregar"</b> de paquete o intervencion se debera mostrar un popup emergente por unos segundos con fade aclarando lo que se agrega y la cantidad de
                            sesiones que lleva agragadas. Los registros deben tener checkbox.
                            Debajo de la tabla estaran los botones <b>"turno", "agregar historia clinica"</b>. Estos botones trabajaran con los registros seleccinados de esta tabla
                            Si se oprime un boton y no hay nada seleccionado, mostrar msg de error.
                            El boton turno direccionara a agenda llevando un array con las intervenciones seleccionadas. La agenda debera ir consumiendo la lista del array segun
                            se vallan asignado el/los turnos. Una vez consumida toda la lista y habiendo oprimido el boton <b>confirmar turno</b> se regresara a esta pantalla denuevo
                            y se refrescara la tabla.
                            La tabla muestra solo los tratamientos pendientes, por lo cual si se ingresa al boton <b>"agregar historia clinica"</b> se eliminaran de la tabla los registros 
                            previamente seleccionados.
                            
                        </div>
                    </div>
                    <div class="panel-footer"> 
                        <button id="nuevo_tratamiento" type="button" class="btn btn-primary" >Nuevo Tratamiento</button>
                        <button id="ver_tratamiento" type="button" class="btn btn-primary" >Ver Tratamiento</button>
                    </div>
                </div>
            </div> 
            <!-- Modal -->
            <div class="modal" id="tratInfo" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                <div class="modal-dialog" >
                    <div class="modal-content well well-lg">
                        <div class="modal-header">
                            <div class="row">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                    <h4 class="modal-title" id="myModalLabel"></h4>
                                </div>
                            </div>                            
                        </div>                                        
                        <div class="modal-body">
                            <!--<div class="well well-sm"> -->
                                <div class="row">
                                    <!--<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"> -->
                                        <div>
                                            <table id="trat_det" class="display" cellspacing="0" width="100%">
                                                <thead>
                                                    <tr>
                                                        <th>Intervenci&oacute;n</th>                                                
                                                        <th>Sesiones</th>
                                                    </tr>
                                                </thead>
                                            </table>
                                        </div>
                                    <!--</div> -->
                                </div>
                            <!--</div>  -->                         
                        </div>
                        <div class="modal-footer">
                            <div id="tratDetalle"></div>                         
                        </div>                         
                    </div>
                    <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->
            </div>            
        </div>
    </div>
</body>
</html>	
      