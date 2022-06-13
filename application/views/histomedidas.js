function pantallaEdicion(){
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
}
function loadMedida(){
    pantallaEdicion();
    valido_fecha_medida = true;
    cambioMedida = false;
    urlMedidasRun = urlBase + 'histo/update_medida';
    var jsonMedida = null;
    $.ajax({async: false,
            type: "POST",
            dataType: "json",
            data:{"idMedida": idMedida},
            url: urlBase + 'histo/load_medida',
            success: function (datax, status, xhr) {
                                jsonMedida = datax;
                        }
        });

    $("#fec_medida").val(jsonMedida.fecha);
    $("#txtBrazo").val(jsonMedida.brazo);
    $("#txtBusto").val(jsonMedida.busto);                                  
    $("#txtCintura").val(jsonMedida.cintura);                    
    $("#txtCaderaAlta").val(jsonMedida.cadera_alta);
    $("#txtCaderaBaja").val(jsonMedida.cadera_baja);
    $("#txtGluteos").val(jsonMedida.gluteos);
    $("#txtMusloSuperior").val(jsonMedida.muslo_superior);
    $("#txtMusloInferior").val(jsonMedida.muslo_inferior);
    $("#txtRodilla").val(jsonMedida.rodilla);
    $("#txtPantorrilla").val(jsonMedida.pantorrilla);
    $("#txtTobillo").val(jsonMedida.tobillo);
}

function newMedida(){
    pantallaEdicion();
    valido_fecha_medida = true;
    cambioMedida = false;
    urlMedidasRun = urlBase + 'histo/add_medida';
    var today = new Date();
    var dd = today.getDate();
    var mm = today.getMonth()+1; //January is 0!
    var yyyy = today.getFullYear();
    if(dd<10) {
        dd='0'+dd
    } 
    if(mm<10) {
        mm='0'+mm
    } 
    today = dd+'/'+mm+'/'+yyyy;
    
    $("#fec_medida").val(today);
    $("#txtBrazo").val(null);
    $("#txtBusto").val(null);                                  
    $("#txtCintura").val(null);                    
    $("#txtCaderaAlta").val(null);
    $("#txtCaderaBaja").val(null);
    $("#txtGluteos").val(null);
    $("#txtMusloSuperior").val(null);
    $("#txtMusloInferior").val(null);
    $("#txtRodilla").val(null);
    $("#txtPantorrilla").val(null);
    $("#txtTobillo").val(null);
}

$("#formMedidas").jqxValidator({        
    hintType: 'label',
    animationDuration: 500,  
    rules: [
            {input: '#fec_medida', 
                message: 'Fecha Incorrecta!', 
                action: 'keyup, blur', 
                    rule: function(input, commit){                                
                             return valido_fecha_medida;
                        }
            },
            {input: '#txtBrazo', 
                message: 'Valor Incorrecto!', 
                action: 'keyup, blur', 
                    rule: function(input, commit){ 
                             var countComma = substr_count(input.val(), ',');
                             var countDot = substr_count(input.val(), '.');
                             if(countComma + countDot > 1 ){
                                 return false;
                             }
                             return true;
                        }
            },
            {input: '#txtBusto', 
                message: 'Valor Incorrecto!', 
                action: 'keyup, blur', 
                    rule: function(input, commit){ 
                             var countComma = substr_count(input.val(), ',');
                             var countDot = substr_count(input.val(), '.');
                             if(countComma + countDot > 1 ){
                                 return false;
                             }
                             return true;
                        }
            },
            {input: '#txtCintura', 
                message: 'Valor Incorrecto!', 
                action: 'keyup, blur', 
                    rule: function(input, commit){ 
                             var countComma = substr_count(input.val(), ',');
                             var countDot = substr_count(input.val(), '.');
                             if(countComma + countDot > 1 ){
                                 return false;
                             }
                             return true;
                        }
            },
            {input: '#txtCaderaAlta', 
                message: 'Valor Incorrecto!', 
                action: 'keyup, blur', 
                    rule: function(input, commit){ 
                             var countComma = substr_count(input.val(), ',');
                             var countDot = substr_count(input.val(), '.');
                             if(countComma + countDot > 1 ){
                                 return false;
                             }
                             return true;
                        }
            },
            {input: '#txtCaderaBaja', 
                message: 'Valor Incorrecto!', 
                action: 'keyup, blur', 
                    rule: function(input, commit){ 
                             var countComma = substr_count(input.val(), ',');
                             var countDot = substr_count(input.val(), '.');
                             if(countComma + countDot > 1 ){
                                 return false;
                             }
                             return true;
                        }
            },
            {input: '#txtGluteos', 
                message: 'Valor Incorrecto!', 
                action: 'keyup, blur', 
                    rule: function(input, commit){ 
                             var countComma = substr_count(input.val(), ',');
                             var countDot = substr_count(input.val(), '.');
                             if(countComma + countDot > 1 ){
                                 return false;
                             }
                             return true;
                        }
            },
            {input: '#txtMusloSuperior', 
                message: 'Valor Incorrecto!', 
                action: 'keyup, blur', 
                    rule: function(input, commit){ 
                             var countComma = substr_count(input.val(), ',');
                             var countDot = substr_count(input.val(), '.');
                             if(countComma + countDot > 1 ){
                                 return false;
                             }
                             return true;
                        }
            },
            {input: '#txtMusloInferior', 
                message: 'Valor Incorrecto!', 
                action: 'keyup, blur', 
                    rule: function(input, commit){ 
                             var countComma = substr_count(input.val(), ',');
                             var countDot = substr_count(input.val(), '.');
                             if(countComma + countDot > 1 ){
                                 return false;
                             }
                             return true;
                        }
            },
            {input: '#txtRodilla', 
                message: 'Valor Incorrecto!', 
                action: 'keyup, blur', 
                    rule: function(input, commit){ 
                             var countComma = substr_count(input.val(), ',');
                             var countDot = substr_count(input.val(), '.');
                             if(countComma + countDot > 1 ){
                                 return false;
                             }
                             return true;
                        }
            },
            {input: '#txtPantorrilla', 
                message: 'Valor Incorrecto!', 
                action: 'keyup, blur', 
                    rule: function(input, commit){ 
                             var countComma = substr_count(input.val(), ',');
                             var countDot = substr_count(input.val(), '.');
                             if(countComma + countDot > 1 ){
                                 return false;
                             }
                             return true;
                        }
            },
            {input: '#txtTobillo', 
                message: 'Valor Incorrecto!', 
                action: 'keyup, blur', 
                    rule: function(input, commit){ 
                             var countComma = substr_count(input.val(), ',');
                             var countDot = substr_count(input.val(), '.');
                             if(countComma + countDot > 1 ){
                                 return false;
                             }
                             return true;
                        }
            }
        ],    
    onSuccess: function(){                      
        var parametros = { 
            "idPaciente" :idPacienteJs ,
            "idMedida" : idMedida,
            "fecha" :  $("#fec_medida").val(),
            "brazo": $("#txtBrazo").val(),
            "busto": $("#txtBusto").val(),
            "cintura": $("#txtCintura").val(),
            "cadera_alta": $("#txtCaderaAlta").val(),
            "cadera_baja": $("#txtCaderaBaja").val(),
            "gluteos": $("#txtGluteos").val(),
            "muslo_superior": $("#txtMusloSuperior").val(),
            "muslo_inferior": $("#txtMusloInferior").val(),
            "rodilla": $("#txtRodilla").val(),
            "pantorrilla": $("#txtPantorrilla").val(),
            "tobillo": $("#txtTobillo").val()
        };                                    
        $.ajax({
            type: "POST",
            dataType: "json",
            url: urlMedidasRun,
            data: parametros,
            success:  function (data) {  
                tableMedidas.ajax.reload(null);
                if(!data.valido){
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
                    tableMedidas.ajax.reload(null);
                    $('#medidasModal').modal('hide');
                    //cargarMedidas();
//                    BootstrapDialog.show({
//                            onshown: function(dialogRef){
//                                            setTimeout(function(){                                                
//                                                $('#medidasModal').modal('hide');
//                                                dialogRef.close();
//                                            }, 2000);
//                                    },
//                            type: BootstrapDialog.TYPE_SUCCESS,
//                            title: 'Informaci&oacute;n',
//                            message: 'Los cambios fueron salvados satisfactoriamente',
//                            draggable: true,								
//                            buttons: [{
//                                        label: 'Ok',
//                                        action: function(dialogRef){
//                                            dialogRef.close();
//                                            $('#medidasModal').modal('hide');
//                                        }
//                                    }]
//                    });                                                                															   
                }
           }
        });
  }                                
}); 

$('#tablaMedidas tbody').on( 'click', 'button.eliminarMedida', function (e) { 

                    e.preventDefault();                              

                    var table = $('#tablaMedidas').DataTable();
                    var parentRow = $(this).parent().parent();
                    var rowData = table.row( parentRow ).data();
                    idMedida = rowData["id"];
                    BootstrapDialog.show({
                            type: BootstrapDialog.TYPE_WARNING,
                            title: 'Atenci&oacute;n!!',
                            message: 'Confirma eliminar la medida?',
                            draggable: true,								
                            buttons: [{
                                        label: 'Si',
                                        action: function(dialogRef){
                                                var parm = {"idMedida" :idMedida};
                                                $.ajax({
                                                        type: "POST",
                                                        dataType: "json",
                                                        url: urlBase + 'histo/elimina_medida',
                                                        data: parm,
                                                        success:  function (data) {
                                                            if(!data.valido){
                                                              BootstrapDialog.show({
                                                                        type: BootstrapDialog.TYPE_DANGER,
                                                                        title: 'Error!!',
                                                                        message: 'No se pudo eliminar el registro',
                                                                        draggable: true,								
                                                                        buttons: [{
                                                                                    label: 'Ok',
                                                                                    action: function(dialogRef){dialogRef.close();}
                                                                                  }]
                                                                });  
                                                            }else{
                                                                tableMedidas.ajax.reload(null);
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
                    tableMedidas.ajax.reload(null);

}); 
$('#tablaMedidas tbody').on( 'click', 'button.editarMedida', function (e) { 

                    e.preventDefault();                              

                    var table = $('#tablaMedidas').DataTable();
                    var parentRow = $(this).parent().parent();
                    var rowData = table.row( parentRow ).data();
                    idMedida = rowData["id"];                    
                    loadMedida();                        
                    $("#medidasModal").modal();
                    $("#medidasModalLabel").html("Editar Medida");
                    tableMedidas.ajax.reload(null);

}); 

