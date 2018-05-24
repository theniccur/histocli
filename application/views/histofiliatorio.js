function newFiliatorio(){
    valido_fecha = true;
    cambioFiliatorio = false;
    var today = new Date();
    var dd = today.getDate();
    var mm = today.getMonth()+1; //January is 0!
    var yyyy = today.getFullYear();
    var urlBase = "<?php echo base_url(); ?>";
    if(dd<10) {
        dd='0'+dd
    } 
    if(mm<10) {
        mm='0'+mm
    } 
    today = dd+'/'+mm+'/'+yyyy;
    
    urlFiliatorioRun = urlBase + 'histo/add_filiatorio';
    $("#txtNombre").val(null);
    $("#txtApellido").val(null);
    $("#fec_nac").val(null);                                  
    $("#txtEdad").val(0);                    
    $("#txtOcupacion").val(null);
    $("#txtHijos").val(0);
    $("#txtDireccion").val(null);
    $("#txtCodPostal").val(null);
    $("#txtTelefono").val(null);
    $("#txtCelular").val(null);
    $("#txtNotas").val(null);
    $("#txtEmail").val(null);
    vSexo = null;
    $("#opcionMasculino").prop('checked', false);
    $("#opcionFemenino").prop('checked', false);
    urlFotoPerfil =  urlBase + 'img/profilex.jpg';
    $("#fotoPerfil").attr('src',urlFotoPerfil);                  
    //$("#fotoPerfil").html("<img src='"+urlFotoPerfil+"' alt='...'>");    
    $("#fec_ingreso").val(today);
}
function loadFiliatorio(){
    valido_fecha = true;
    urlFiliatorioRun = urlBase + 'histo/update_filiatorio';
    //traigo los datos filiatorios del paciente
    $.ajax({async: false,
            type: "POST",
            dataType: "json",
            data:{"idPacienteJs": idPacienteJs},
            url: urlBase + 'histo/get_filiatorio',
            success: function (datax, status, xhr) {
                                jsonFiliatorio = datax;
                        }
        });

    cambioFiliatorio = false;
    $("#nombreH4").html(jsonFiliatorio.nombre+' '+jsonFiliatorio.apellido);
    $("#txtNombre").val(jsonFiliatorio.nombre);
    $("#txtApellido").val(jsonFiliatorio.apellido);
    $("#fec_nac").val(jsonFiliatorio.fecha_nac);   
    $("#fec_ingreso").val(jsonFiliatorio.fecha_ingreso);
    $("#txtEdad").val(jsonFiliatorio.edad);                    
    $("#txtOcupacion").val(jsonFiliatorio.ocupacion);             
    $("#txtHijos").val(jsonFiliatorio.hijos);
    $("#txtDireccion").val(jsonFiliatorio.direccion);
    $("#txtCodPostal").val(jsonFiliatorio.codpostal);
    $("#txtTelefono").val(jsonFiliatorio.telefono);
    $("#txtCelular").val(jsonFiliatorio.celular);
    $("#txtNotas").val(jsonFiliatorio.notas);
    $("#txtEmail").val(jsonFiliatorio.email);
    vSexo = jsonFiliatorio.sexo;
    if(vSexo === 'M'){
        $("#opcionMasculino").prop('checked', true);
        $("#opcionFemenino").prop('checked', false);
    }else{
        $("#opcionFemenino").prop('checked', true);
        $("#opcionMasculino").prop('checked', false);
     }    
     urlFotoPerfil = urlBase + 'img/'+jsonFiliatorio.foto;
    
     $("#fotoPerfil").attr('src',urlFotoPerfil);                     
//                     $("#btnFiliatorio").addClass("disabled");
//                     $("#btnCanelFiliatorio").addClass("disabled");
}

function cargarFiliatorio(){
    if(idPacienteJs === 0){
        newFiliatorio();
    }else loadFiliatorio();  
};

$("#formFiliatorio").jqxValidator({
    hintType: 'label',
    animationDuration: 500,        
    rules: [
        {input: '#txtNombre', 
        message: 'Debe ingresar el nombre !', 
        action: 'keyup, blur', 
        rule: 'required'
        },
        {input: '#txtEmail',
        message: 'Debe ingresar un mail valido !', 
        action: 'keyup, blur', 
        rule: 'email'                            
        },
        {input: '#txtApellido', 
        message: 'Debe ingresar el apellido !', 
        action: 'keyup, blur', 
          rule: 'required'
        },                        
        {input: '#opcionMasculino', 
        message: 'Debe seleccionar el sexo !', 
        action: 'keyup, blur', 
            rule: function(input, commit){
                  if($("#opcionMasculino :checked").length === 0 && $("#opcionFemenino :checked").length === 0 ){      
                         return true;
                     }
                        return false;
                }
        },
        {input: '#fec_nac', 
        message: 'Fecha Incorrecta!', 
        action: 'keyup, blur', 
            rule: function(input, commit){                                
                     return valido_fecha;
                }
        },
        {input: '#fec_ingreso', 
        message: 'Fecha Incorrecta!', 
        action: 'keyup, blur', 
            rule: function(input, commit){                                
                     return valido_fecha;
                }
        }          
        ], 
    onSuccess: function(){
                        
        var parametros = { 
            "idPaciente" :idPacienteJs ,
            "nombre" :  $("#txtNombre").val().trim(),
            "apellido" : $("#txtApellido").val().trim(),
            "telefono" : $("#txtTelefono").val(),
            "celular" : $("#txtCelular").val(),
            "fecha_nac" : $("#fec_nac").val(),
            "fecha_ingreso" : $("#fec_ingreso").val(),
            "notas" : $("#txtNotas").val(),
            "email" :  $("#txtEmail").val(),
            "sexo" : vSexo,
            "edad":  $("#txtEdad").val(),
            "ocupacion": $("#txtOcupacion").val(),
            "direccion": $("#txtDireccion").val(),
            "codpostal": $("#txtCodPostal").val(),
            "hijos": $("#txtHijos").val(),
            "foto": "falta la foto.jpg" 
        };                                    
        $.ajax({
            type: "POST",
            dataType: "json",
            url: urlFiliatorioRun,
            data: parametros,
            success:  function (data) {                                    
                if(!data.valido){
                    idPacienteJs = 0;
                    cargarFiliatorio();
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
                }else{ //$('#turnos').ajaxloader('hide');
                    idPacienteJs = data.id;                                        
                    cambioFiliatorio = false;
                    cargarFiliatorio();
                    BootstrapDialog.show({
                            onshown: function(dialogRef){
                                            setTimeout(function(){
                                                dialogRef.close();                                                
                                            }, 2000);
                                    },
                            onhide: function(dialogRefh){
                                window.location = urlBase+'fichapacientes';
                            },
                            type: BootstrapDialog.TYPE_SUCCESS,
                            title: 'Informaci&oacute;n',
                            message: 'Los cambios fueron salvados satisfactoriamente',
                            draggable: true,								
                            buttons: [{
                                        label: 'Ok',
                                        action: function(dialogRef){
                                            dialogRef.close(); 
                                        }
                                    }]
                    });                     
                 }
           }
        });
  }                                
}); 