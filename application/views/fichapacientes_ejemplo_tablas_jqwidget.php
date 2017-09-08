<!DOCTYPE html>
<html>
<head>
       
       
       <link href='<?=base_url();?>css/temas/redmond/jquery-ui.theme.css' rel='stylesheet' type="text/css" />      
       <link rel="stylesheet" href="<?=base_url();?>js/jqwidgets/styles/jqx.base.css" type="text/css" />
       <link href='<?=base_url();?>js/jqwidgets/styles/jqx.ui-redmond.css' rel='stylesheet' type="text/css" />   
       <link rel="stylesheet" href="<?=base_url();?>css/ajaxLoader/ajaxloader.css" type="text/css" /> 
       <link rel="stylesheet" href="<?=base_url();?>css/messi/messi.min.css" type="text/css" />
        
        
         
        <script type="text/javascript" src="<?=base_url();?>js/jquery-1.10.2.min.js"></script>
	<script type="text/javascript" src="<?=base_url();?>js/jqwidgets/jqxcore.js"></script>
        <script type="text/javascript" src="<?=base_url();?>js/jqwidgets/jqxdata.js"></script>
    	<script type="text/javascript" src="<?=base_url();?>js/jqwidgets/jqxscrollbar.js"></script>
    	<script type="text/javascript" src="<?=base_url();?>js/jqwidgets/jqxbuttons.js"></script>
    	<script type="text/javascript" src="<?=base_url();?>js/jqwidgets/jqxpanel.js"></script>  
        <script type="text/javascript" src="<?=base_url();?>js/jqwidgets/jqxlistbox.js"></script>
        <script type="text/javascript" src="<?=base_url();?>js/jqwidgets/jqxradiobutton.js"></script>
        <script type="text/javascript" src="<?=base_url();?>js/jqwidgets/jqxeditor.js"></script>
        <script type="text/javascript" src="<?=base_url();?>js/jqwidgets/jqxwindow.js"></script>      
        <script type="text/javascript" src="<?=base_url();?>js/jqwidgets/jqxtabs.js"></script>     			
    	<script type="text/javascript" src="<?=base_url();?>js/jqwidgets/jqxdropdownlist.js"></script>
        <script type="text/javascript" src="<?=base_url();?>js/jqwidgets/jqxinput.js"></script>
    	<script type="text/javascript" src="<?=base_url();?>js/jqwidgets/jqxtooltip.js"></script>       
    	<script type="text/javascript" src="<?=base_url();?>js/jqwidgets/jqxdatetimeinput.js"></script> 
    	<script type="text/javascript" src="<?=base_url();?>js/jqwidgets/jqxcalendar.js"></script> 
        <script type="text/javascript" src="<?=base_url();?>js/jqwidgets/globalization/globalize.js"></script>
        <script type="text/javascript" src="<?=base_url();?>js/jqwidgets/jqxdatatable.js"></script>
        <script type="text/javascript" src="<?=base_url();?>js/jqwidgets/jqxvalidator.js"></script>
    	<script type="text/javascript" src="<?=base_url();?>js/messi/messi.min.js"></script>
        <script type="text/javascript" src="<?=base_url();?>js/ajaxLoader/jquery.ajaxloader.1.5.1.min.js"></script>

<script>
	
	$(document).ready(function() {	
            var sourcePaciente = null;
            var sourceTratamientos = null;
            var valor = 1;
            var parametros = {"id_paciente": valor};     
            var tratamientosDA	= null;
						
            $("#tratamientoPaciente").html('Tratamientos');		
						
            $.ajax({
                    async: false,
                    url: "<?=base_url();?>fichapacientes/load_pacientes",
                    success: function (data, status, xhr) {
                        sourcePaciente = {datatype: "json",
                                          datafields: [
                                                        { name: 'idPaciente' },
                                                        { name: 'nombre' },
                                                        { name: 'apellido' },
                                                        { name: 'celular' },
                                                        { name: 'sexo' },
                                                        { name: 'email' },
                                                        { name: 'telefono' },
                                                        { name: 'notas' },
                                                        { name: 'fotoPerfil' } ,
                                                        { name: 'fecha_nac' },
                                                        { name: 'vitales' },
                                                        { name: 'fotos' }
                                                       ],
                                           id: 'id',
                                                       //cache: false,
                                                       //root: 'Rows',													                                     
                                           localdata: $.parseJSON(data)                                                   
                                        }
                                    }
            });	
//--------ARMO EL DETALLE DE CADA PACIENTE ---------------------------------------------------------------------------------									
            var detallePacientes = function (id, row, element, rowinfo) {
                var tabsdiv = null;
                var information = null;
                var notes = null;
                var medidas = null;
		
                // update the details height.
                rowinfo.detailsHeight = 200;
			  
                element.append($('<div style="margin: 10px;"><ul style="margin-left: 30px;"><li class="title">Title</li><li>Notas</li><li>Medidas</li></ul><div class="information"></div><div class="notes"></div><div class="medidas"></div></div>'));
                tabsdiv = $(element.children()[0]);
                if (tabsdiv != null) {
                    information = tabsdiv.find('.information');
                    notes = tabsdiv.find('.notes');
                    medidas = tabsdiv.find('.medidas');
                    var title = tabsdiv.find('.title');
                    title.text(row.nombre);
                    var container = $('<div style="margin: 5px;"></div>')
                    container.appendTo($(information));
                    var photocolumn = $('<div style="float: left; width: 20%;"></div>');
                    var leftcolumn = $('<div style="float: left; width: 40%;"></div>');
                    var rightcolumn = $('<div style="float: left; width: 40%;"></div>');
                    container.append(photocolumn);
                    container.append(leftcolumn);
                    container.append(rightcolumn);
                    var photo = $("<div class='jqx-rc-all' style='margin: 5px;'></div>");
                    var image = $("<div style='margin-top: 10px;'></div>");
                    var imgurl = '<?=base_url();?>img/' + row.fotoPerfil.toLowerCase();
                    var img = $('<img height="80" src="' + imgurl + '"/>');
                    image.append(img);
                    image.appendTo(photo);
                    photocolumn.append(photo);
                    var firstname = "<div style='margin: 10px;'><b>Nombre:</b> " + row.nombre + "</div>";
                    var lastname = "<div style='margin: 10px;'><b>Apellido:</b> " + row.apellido + "</div>";
                    var title = "<div style='margin: 10px;'><b>Telefono:</b> " + row.telefono + "</div>";
                    var address = "<div style='margin: 10px;'><b>Celular:</b> " + row.celular + "</div>";
                    $(leftcolumn).append(firstname);
                    $(leftcolumn).append(lastname);
                    $(leftcolumn).append(title);
                    $(leftcolumn).append(address);
                    var postalcode = "<div style='margin: 10px;'><b>Email:</b> " + row.email + "</div>";
                    var city = "<div style='margin: 10px;'><b>Fecha Nac.:</b> " + row.fecha_nac + "</div>";
                   // var phone = "<div style='margin: 10px;'><b>Phone:</b> " + row.homephone + "</div>";
                   // var hiredate = "<div style='margin: 10px;'><b>Hire Date:</b> " + row.hiredate + "</div>";
                    $(rightcolumn).append(postalcode);
                    $(rightcolumn).append(city);
                   // $(rightcolumn).append(phone);
                   // $(rightcolumn).append(hiredate);
                   var notasHtml = '<div style="white-space: normal; margin: 5px;"><span>' + row.notas + '</span></div>';
                    $(notes).append(notasHtml);
					
					//armo la tabla de signos vitales
				
                    var tabla = '<table id="signosvitales" border="1"><thead>';
                    var tablaHeads = '<tr><th align="left">Signos Vitales</th>';
                    var tablaBodys = '<tbody>';		
                    var registros = 0;

                    tablaBodys = tablaBodys + '<tr><td>BMI</td>';
                    for (var i = 0; i < row.vitales.length; i++) {
                                registros++;
                                tablaHeads = tablaHeads+'<th align="left">'+row.vitales[i].fecha+'</th>';
                                tablaBodys = tablaBodys+'<td>'+row.vitales[i].bmi+'</td>';
                   };	
                    tablaBodys = tablaBodys + '</tr>';
                    tablaBodys = tablaBodys + '<tr><td>Frecuencia Cardiaca</td>';
                    for (var i = 0; i < row.vitales.length; i++) {
                                tablaBodys = tablaBodys+'<td>'+row.vitales[i].freqcardiaca+'</td>';
                   };	
                    tablaBodys = tablaBodys + '</tr>';
                    tablaBodys = tablaBodys + '<tr><td>Frecuencia Respiratoria</td>';
                    for (var i = 0; i < row.vitales.length; i++) {
                                tablaBodys = tablaBodys+'<td>'+row.vitales[i].freqrespiratoria+'</td>';
                   };	
                    tablaBodys = tablaBodys + '</tr>';										
                    tablaBodys = tablaBodys + '<tr><td>Peso</td>';
                    for (var i = 0; i < row.vitales.length; i++) {
                                tablaBodys = tablaBodys+'<td>'+row.vitales[i].peso+'</td>';
                   };	
                    tablaBodys = tablaBodys + '</tr>';						
                    tablaBodys = tablaBodys + '<tr><td>Talla</td>';
                    for (var i = 0; i < row.vitales.length; i++) {
                                tablaBodys = tablaBodys+'<td>'+row.vitales[i].talla+'</td>';
                   };	
                    tablaBodys = tablaBodys + '</tr>';		
                    tablaBodys = tablaBodys + '<tr><td>Tension Arterial Diastolica</td>';
                    for (var i = 0; i < row.vitales.length; i++) {
                                tablaBodys = tablaBodys+'<td>'+row.vitales[i].tarterialdiastolica+'</td>';
                   };	
                    tablaBodys = tablaBodys + '</tr>';	
                    tablaBodys = tablaBodys + '<tr><td>Tension Arterial Sistolica</td>';
                    for (var i = 0; i < row.vitales.length; i++) {
                                tablaBodys = tablaBodys+'<td>'+row.vitales[i].tarterialsistolica+'</td>';
                   };	
                    tablaBodys = tablaBodys + '</tr>';	
                    tablaHeads = tablaHeads + '</tr></thead>';
                    tablaBodys = tablaBodys + '</tbody>';
                    tabla = tabla + tablaHeads + tablaBodys + '</table>';
                    if(registros > 0){
                            var medidascontainer = $('<div style="white-space: normal; margin: 5px;"><span>' + tabla + '</span></div>')
                    }else   var medidascontainer = $('<div style="white-space: normal; margin: 5px;"><span> SIN REGISTROS </span></div>');

                    $(medidas).append(medidascontainer);
                    $(tabsdiv).jqxTabs({ width: 550, height: 170,theme: 'ui-redmond' });
                }
            }
//------------------------------------------------------------------------------------------------------------------------------	
			
            var pacientesDA = new $.jqx.dataAdapter(sourcePaciente, { autoBind: true });
						
            $("#pacientes").jqxDataTable({
                width: 570,
                theme: 'ui-redmond',
                source: pacientesDA,
                columnsResize: true,
                pageable: true,
                pageSize: 5,
                rowDetails: true,
                sortable: true,				
               // ready: function()
               // {
                   // $("#pacientes").jqxDataTable('selectRow', 0);
					
					// expand the first details.
                    //$("#dataTable").jqxDataTable('showDetails', 0);
              //  },
                initRowDetails: detallePacientes,
                columns: [
                            { text: 'Nombre', dataField: 'nombre', width: 200},
                            { text: 'Apellido', dataField: 'apellido', width: 200 },
                            { text: 'Celular', dataField: 'celular', width: 150 }
                  ]
            });
		
            $("#pacientes").on('rowSelect', function (event) {
                            // event.args
                            // row key - event.args.key
                            // row index - event.args.index
                            // row data - event.args.row
                            // key === Employee ID	
                            var row = event.args.row; 
                            parametros = {"id_paciente": row['idPaciente'] }; 
                            var html = 'Tratamientos '+row['nombre'] + ' '+row['apellido'];
                            $("#tratamientoPaciente").html(html);							


                                        //------ARMO LA TABLA DE FOTOS DEL PACIENTE SELECCIONADO ---------------------------
                    if(row['fotos']){
                           var fotosPacientesDA = new $.jqx.dataAdapter(row['fotos'], { autoBind: true });				
                                        //----MUESTRO LA TABLA SI TIENE FOTOS ------	
                            $("#fotosPacientes").jqxDataTable(
                            {
                                    width: 500,
                                    source:fotosPacientesDA,
                                    sortable: true,
                                    pageable: true,
                                    pageSize: 2,
                                    pagerButtonsCount: 5,
                                    enableHover: false,
                                    selectionMode: 'none',                
                                    rendered: function () {
                                                    $(".ampliar").jqxButton();
                                                    $(".ampliar").click(function () {
                                                    alert('aca se muestra la foto en grande');
                                                    });
                                            },
                                    columns: [{
                                              text: row['nombre'] + ' '+row['apellido'], 
                                              align: 'left', 
                                              dataField: 'nombre',
                                              // row - row's index.
                                              // column - column's data field.
                                              // value - cell's value.
                                              // rowData - rendered row's object.
                                              cellsRenderer: function (rowt, column, value, rowData) {

                                                                  var container = "<div>";
                                                                  var item = "<div style='float: left; width: 210px; overflow: hidden; white-space: nowrap; height: 265px;'>";
                                                                  var image = "<div style='margin: 5px; margin-bottom: 3px;'>";
                                                                  var imgurl = '<?=base_url();?>img/'+rowData.ruta;
                                                                  var img = '<img width=160 height=120 style="display: block;" src="' + imgurl + '"/>';
                                                                  image += img;
                                                                  image += "</div>";
                                                                  var info = "<div style='margin: 5px; margin-left: 10px; margin-bottom: 3px;'>";
                                                                  info += "<div><i>" + rowData.nombre + "</i></div>";
                                                                  info += "<div>Fecha: " + rowData.fecha + "</div>";
                                                                  info += "<div>Descripcion: " + rowData.descripcion + "</div>";
                                                                  info += "</div>";
                                                                  var ampliar = "<button class='ampliar' style='margin: 5px; width: 80px; left: -40px; position: relative; margin-left: 50%; margin-bottom: 3px;'>Ver</button>";
                                                                  item += image;
                                                                  item += info;
                                                                  item += ampliar;
                                                                  item += "</div>";
                                                                  container += item;

                                                                  container += "</div>";
                                                                  return container;
                                                          }
                                              }
                                                                        ]					
                            });								
                    } else {
                    /// MUESTRO LA TABLA VACIA SI NO TIENE FOTOS ---------------
                            $("#fotosPacientes").jqxDataTable('clear');
                    }
                                        //----------------------------------------------------------------------------------			

                                        //------OBTENGO LOS TRATAMIENTOS DEL PACIENTE SELECCIONADO -----------------			
                    $.ajax({
                            async: false,
                            type: "POST",
                            url: "<?=base_url();?>fichapacientes/load_tratamientos",
                                                data: parametros,
                                                success: function (data, status, xhr) {
                                                sourceTratamientos = {datatype: "json",
                                                                      datafields: [
                                                                                { name: 'nombre' },
                                                                                { name: 'profesional' },
                                                                                { name: 'fecha' },
                                                                                { name: 'intervencion' },
                                                                                { name: 'departamento' },
                                                                                { name: 'diagnosticos' },
                                                                                { name: 'descrip_intervencion' },	
                                                                                { name: 'descrip_preliminar' }																	
                                                                          ],
                                                                        id: 'id',												                                     
                                                                        localdata: $.parseJSON(data)                                                   
                                                                    }
                                                }
                    });
                                        //-----------------------------------------------------------------------------
                    tratamientosDA = new $.jqx.dataAdapter(sourceTratamientos, { autoBind: true });									

                    $("#tratamientos").jqxDataTable({source:tratamientosDA});						
								
            });
			
//--------------ARMO EL DETALLE DE CADA TRATAMIENTO -------------------------------------------

            var detalleTratamientos = function (id, row, element, rowinfo) {
                var tabsdiv = null;
                var information = null;
                var inter = null;
                var preli = null;
		
                // update the details height.
                rowinfo.detailsHeight = 200;
			  
                element.append($('<div style="margin: 10px;"><ul style="margin-left: 30px;"><li class="title">Title</li><li>Detalles de la intervencion</li><li>Observacion preliminar</li></ul><div class="information"></div><div class="inter"></div><div class="preli"></div></div>'));
                tabsdiv = $(element.children()[0]);
                if (tabsdiv != null) {
                    information = tabsdiv.find('.information');
                    inter = tabsdiv.find('.inter');
                    preli = tabsdiv.find('.preli');
                    var title = tabsdiv.find('.title');
                    title.text(row.nombre);
                    var container = $('<div style="margin: 5px;"></div>')
                    container.appendTo($(information));
                    var leftcolumn = $('<div style="float: left; width: 50%;"></div>');
                    var rightcolumn = $('<div style="float: left; width: 50%;"></div>');
                    container.append(leftcolumn);
                    container.append(rightcolumn);
                    var fecha = "<div style='margin: 10px;'><b>Fecha:</b> " + row.fecha + "</div>";
                    var nombre = "<div style='margin: 10px;'><b>Nombre:</b> " + row.nombre + "</div>";
                    var interv = "<div style='margin: 10px;'><b>Intervencion:</b> " + row.intervencion + "</div>";
                    var prof = "<div style='margin: 10px;'><b>Profesional:</b> " + row.profesional + "</div>";
                    $(leftcolumn).append(fecha);
                    $(leftcolumn).append(nombre);
                    $(leftcolumn).append(interv);
                    $(leftcolumn).append(prof);
                    var dep = "<div style='margin: 10px;'><b>Departamento:</b> " + row.departamento + "</div>";
                    var diag = '';
                    for (var i = 0; i < row.diagnosticos.length; i++) {
                                    if(i > 0){
                                        diag = diag +', ';
                                    }
                                    diag = diag + row.diagnosticos[i].nombre;
                    };
                    diag = "<div style='margin: 10px;'><b>Diagnosticos:</b> " + diag + "</div>";
                    $(rightcolumn).append(dep);
                    $(rightcolumn).append(diag);
                    var interHtml = '<div style="white-space: normal; margin: 5px;"><span>' + row.descrip_intervencion + '</span></div>';
                    $(inter).append(interHtml);
                    var preliHtml = '<div style="white-space: normal; margin: 5px;"><span>' + row.descrip_preliminar + '</span></div>';
                    $(preli).append(preliHtml);
					
                    $(tabsdiv).jqxTabs({ width: 650, height: 170,theme: 'ui-redmond' });
                }
            }
//---------------------------------------------------------------------------------------------
			
            $("#tratamientos").jqxDataTable({
                width: 700,
                theme: 'ui-redmond',
                pageable: true,
                pageSize: 5,
                columnsResize: true,
                rowDetails: true,
                sortable: true,							
                initRowDetails: detalleTratamientos,
                columns: [
                    { text: 'Fecha', dataField: 'fecha', width: 100 },
                    { text: 'Nombre', dataField: 'nombre', width: 200 },
                    { text: 'Intervencion', dataField: 'intervencion', width: 200 },
                    { text: 'Profesional', dataField: 'profesional', width: 200 }					
                ]
            });
        });
</script>	
</head>
<body class='default'>
    <div id=mainFicha>
        <div style= "float: left;height: 250px; width: 580px;">
            <h3 style="font-size: 16px; font-family: Verdana;">Ficha de pacientes</h3>
            <div id="pacientes"></div>
            <div style="margin-top: 30px;">
                <div id="fotosPacientes"></div>
            </div>				
        </div>
        <div style= "float: right;height: 800px; width: 750px;">
                <h3 style="font-size: 16px; font-family: Verdana;"><?php echo '<div id=tratamientoPaciente> </div>' ?></h3>
                <div id="tratamientos"></div>
        </div>
    </div>
				 	
</body>
</html>	
      