 <!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="<?=base_url();?>js/DataTables-1.10.6/media/css/jquery.dataTables.css" >
    <link rel="stylesheet" href="<?=base_url();?>js/DataTables-1.10.6/extensions/Responsive/css/dataTables.responsive.css" >             	
    <link rel="stylesheet" href="<?=base_url();?>js/rating-star/star-rating.min.css" >
    
    <script type="text/javascript" src="<?=base_url();?>js/DataTables-1.10.6/media/js/jquery.dataTables.js"></script>
    <script type="text/javascript" src="<?=base_url();?>js/DataTables-1.10.6/extensions/Responsive/js/dataTables.responsive.min.js"></script>
    <script type="text/javascript" src="<?=base_url();?>js/rating-star/star-rating.min.js"></script>

    <script>
        $(document).ready(function() {	
            $('#altas').on('click', function(){
                var url = "<?php echo base_url().'histo/new_histo';?>";
                $(location).attr('href',url); 
            });
            var table = $('#pacientes').DataTable( {
                "sAjaxSource": "<?=base_url();?>fichapacientes/load_pacientes",
                "sAjaxDataProp": "",
                "info": false,
                select: {
                    style: 'os'
                },
                language: {
                    "sProcessing":     "Procesando...",
                    "sZeroRecords":    "No se encontraron resultados",
                    "sEmptyTable":     "No hay registros" ,
                    "search": "_INPUT_",	
                    "searchPlaceholder": "Buscar..."													
                },
                "responsive": true,
                "scrollY": 250,     
                "paging": false,
                "columns": [
            //{ "data": "idPaciente" },
                    {
                        data: null,
                        width: 80,
                        className: "center",
                defaultContent: '<div class= "row">\n\
                                    <div class="col-lg-11 col-sm-11 col-xs-12">\n\
                                        <button type="button" class="turno btn btn-outline col-lg-4 col-sm-4 col-xs-4" data-toggle="tooltip" title="Nuevo turno"><i class="fa fa-calendar-plus-o fa-lg" style="color:#286090"></i></button>\n\
                                        <button type="button" class="historia btn btn-outline col-lg-4 col-sm-4 col-xs-4" data-toggle="tooltip" title="Historia clínica"><i class="fa fa-hospital-o fa-lg" style="color:#286090"></i></button>\n\
                                        <button type="button" class="tratamientos btn btn-outline col-lg-4 col-sm-4 col-xs-4" data-toggle="tooltip" title="Tratamientos"><i class="fa fa-medkit fa-lg" style="color:#286090"></i></button>\n\
                                    </div>\n\
                                </div>'
                    },
                    { "data": "nombre" },
                    { "data": "apellido" },
                    { "data": "telefono" },
                    { "data": "fecha_nac" },                                               
                    { "data": "email" }						
                ]
            }) ;
        });
	</script>	
</head>
<style>
    div.container { max-width: 1200px }  
    .modal-dialog {
        max-width: 350px;
    }
    @media(max-width:768px) {
        .modal-dialog {
            max-width: 300px;
        }
    }      
</style>
<body>
    <div id="wrapper">
        <div id="page-wrapper">
            <div class="col-lg-12">
                <div class="panel panel-default" id="fichaTabla">
                    <div class="panel-heading">
                        <h4>Ficha de Pacientes  </h4>
                    </div>
                    <div class="panel-body">
                        <div class="table-responsive">
                            <table id="pacientes" class="table table-striped table-bordered responsive nowrap compact" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th></th>
                                        <th>Nombre</th>
                                        <th>Apellido</th>
                                        <th>Tel&eacute;fono</th>
                                        <th>Fec.Nac.</th>                                                
                                        <th>Email</th>						
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                    <div class="panel-footer">
                        <button id="altas" type="button" class="btn btn-primary" >Nuevo Paciente</button>
                    </div>
                </div>
            </div>
            <!-- Modal -->
            <div class="modal fade" id="foto-paciente" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                <div class="modal-dialog" >
                    <div class="modal-content well well-lg">
                        <div class="modal-header">
                            <div class="row">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                    <h2 class="modal-title" id="myModalLabel"></h2>
                                </div>
                            </div>                            
                        </div>                                        
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="well well-sm">
                                        <span id="foto-perfil"></span>
                                        <div><p id="notas"></p></div>   
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2"></div>
                                <div class="col-lg-10 col-md-10 col-sm-10 col-xs-12">
                                    <div id="contRank"><input id="rating-input" type="number" /></div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <div class="row">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">   
                                    <!--<button type="button" class="btn btn-primary" >Historia Cl&iacute;nica</button>
                                    <div class="col-md-6 col-sm-6 col-xs-6"><span id="botonTurno"></span></div> 
                                    -->
                                    <div><span id="botonHisto"></span></div>
                                </div>
                            </div>
                        </div> 
                    </div>
                    <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->
            </div>
        </div>
    </div>
</body>
<script>
    var paciente;
    //var tabla = $('#pacientes').DataTable();
      $('#rating-input').rating({
              min: 0,
              max: 5,
              step: 1,
              size: 'sm',
              showClear: false,
              showCaption: false
           });
        $('#rating-input').on('rating.change', function(event, value, caption) {                       
            $.ajax({
                    type: "POST",
                    dataType: "json",
                    url: "<?=base_url();?>fichapacientes/ratePaciente",
                    data: {"paciente" : paciente,
                           "rank" : value},
                    success:  function (data) {
                        var tabla = $('#pacientes').DataTable();
                        tabla.ajax.reload();
                }                        
            });            
        });           
    $('#pacientes tbody').on( 'click', 'button.turno', function (e) { 
        var tabla = $('#pacientes').DataTable();
        var parentRow = $(this).parent().parent().parent().parent();
        var rowData = tabla.row( parentRow ).data();        
        
        window.location.href = "<?php echo base_url().'calendar/turno_paciente/';?>"+rowData['idPaciente'];
    });
    $('#pacientes tbody').on( 'click', 'button.historia', function (e) { 
        
        var tabla = $('#pacientes').DataTable();
        var parentRow = $(this).parent().parent().parent().parent();
        var rowData = tabla.row( parentRow ).data();      
   
        window.location.href = "<?php echo base_url().'histo/load_histo/';?>"+rowData['idPaciente'];
    });    
    $('#pacientes tbody').on( 'click', 'button.tratamientos', function (e) { 
        
        var tabla = $('#pacientes').DataTable();
        var parentRow = $(this).parent().parent().parent().parent();
        var rowData = tabla.row( parentRow ).data(); 
        window.location.href = "<?php echo base_url().'tratamientos/tratamientos_paciente/';?>"+rowData['idPaciente'];
    }); 
    $('#pacientes tbody').on( 'click', 'td:not(:first-child)', function (e) {
        e.preventDefault();                              
        var tabla = $('#pacientes').DataTable();
        //var parentRow = $(this).parent().parent().parent().parent();  
        var parentRow = $(this).parent();
        var rowData = tabla.row( parentRow ).data();
       
        var rowJson = JSON.stringify(rowData);
        var nota = rowData["notas"];
        if (nota == null){
            nota = "";
        }else nota = "<br>"+ nota;
        
        paciente = rowData['idPaciente'];
        console.log(rowData["ranking"]);
        
        $('#rating-input').rating('clear');
        $('#rating-input').rating('update', rowData["ranking"]);
        $("#foto-paciente").modal();
        $("#myModalLabel").html(rowData["nombre"]+" "+rowData["apellido"]);
        $("#foto-perfil").html("<img src='<?=base_url();?>img/"+rowData["foto"]+"'class='img-responsive center-block' />");
        $("#notas").html(nota);
//                    $("#botonHisto").html("<a href='<?=base_url();?>histo/load_histo/"+rowData['idPaciente']+"' class='btn btn-primary' role='button'>Historia Cl&iacute;nica</a>");
//                    $("#botonTurno").html("<a href='<?=base_url();?>calendar/turno_paciente/"+rowData['idPaciente']+"' class='btn btn-primary' role='button'>Nuevo Turno</a>");	

    }); 
</script>
</html>	
      