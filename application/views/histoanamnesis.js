function newAnamnesis(){
    var urlBase = "<?php echo base_url(); ?>";
    cambioAnamnesis = false;
    urlAnamnesisRun = urlBase + 'histo/add_anamnesis';
    $("#txtPatologicos").val(null);
    $("#txtRm").val(null);
    $("#txtAlimentario").val(null); 
    $("#txtAlergias").val(null);
    $("#txtSueno").val(null);
    $("#txtObservaciones").val(null);
    vFisica = null;
    vAlcohol = null;
    vTabaco = null;
    $("#opFisica1").prop('checked', false);
    $("#opFisica2").prop('checked', false);
    $("#opFisica3").prop('checked', false);
    $("#opFisica4").prop('checked', false);
    $("#opAlcohol1").prop('checked', false);
    $("#opAlcohol2").prop('checked', false);
    $("#opAlcohol3").prop('checked', false);
    $("#opAlcohol4").prop('checked', false);
    $("#opTabaco1").prop('checked', false);
    $("#opTabaco2").prop('checked', false);
};

function loadAnamnesis(){
    //traigo los datos anamnesis del paciente
    $.ajax({async: false,
            type: "POST",
            dataType: "json",
            data:{"idPaciente": idPacienteJs},
            url: urlBase + 'histo/get_anamnesis',
            success: function (datax, status, xhr) {
                                jsonAnamnesis = datax;
                        }
        });

    if(jsonAnamnesis.length !== 0){
        urlAnamnesisRun = urlBase + 'histo/update_anamnesis';
        cambioAnamnesis = false;
        $("#txtPatologicos").val(jsonAnamnesis.patologicos);
        $("#txtRm").val(jsonAnamnesis.rm);
        $("#txtAlimentario").val(jsonAnamnesis.alimentario);   
        $("#txtAlergias").val(jsonAnamnesis.alergias);
        $("#txtSueno").val(jsonAnamnesis.sueno);                    
        $("#txtObservaciones").val(jsonAnamnesis.observaciones);         
        if(jsonAnamnesis.fisica !== null){
            vFisica = jsonAnamnesis.fisica;
            $("input[name=fisica][value=" + vFisica + "]").prop('checked', true);
        }else{
            vFisica = null;
            $("#opFisica1").prop('checked', false);
            $("#opFisica2").prop('checked', false);
            $("#opFisica3").prop('checked', false);            
        }
        if(jsonAnamnesis.alcohol !== null){
            vAlcohol =  jsonAnamnesis.alcohol;
            $("input[name=alcohol][value=" + vAlcohol + "]").prop('checked', true);
        }else{
            vAlcohol = null;
            $("#opAlcohol1").prop('checked', false);
            $("#opAlcohol2").prop('checked', false);
            $("#opAlcohol3").prop('checked', false);
            $("#opAlcohol4").prop('checked', false);            
        }
        if(jsonAnamnesis.tabaco !== null){
            vTabaco = jsonAnamnesis.tabaco;
            $("input[name=tabaco][value=" + vTabaco + "]").prop('checked', true);
        }else{
            vTabaco = null;
            $("#opTabaco1").prop('checked', false);
            $("#opTabaco2").prop('checked', false);            
        }        
        
    }else{
        newAnamnesis();
    }
};
function cargarAnamnesis(){
    if(idPacienteJs === 0){
        newAnamnesis();
    }else loadAnamnesis();  
};

$("#formAnamnesis").jqxValidator({
        
    hintType: 'label',
    animationDuration: 500,  
    //aca agregar una rule para validar de que se haya ingresado un paciente..eu el idPaciente !=null
    onSuccess: function(){
        var parametros = { 
            "idPaciente" :idPacienteJs ,
            "patologicos" :  $("#txtPatologicos").val().trim(),
            "rm" : $("#txtRm").val().trim(),
            "alimentario" : $("#txtAlimentario").val().trim(),
            "alergias" : $("#txtAlergias").val().trim(),
            "sueno" : $("#txtSueno").val(),
            "observaciones" : $("#txtObservaciones").val().trim(),
            "fisica" : vFisica,
            "alcohol" : vAlcohol,
            "tabaco" : vTabaco
        };                                    
        $.ajax({
            type: "POST",
            dataType: "json",
            url: urlAnamnesisRun,
            data: parametros,
            success:  function (data) {                                    
                if(!data.valido){
                    //idPacienteJs = 0;
                    cargarAnamnesis();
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
                    cambioAnamnesis = false;
                    cargarAnamnesis();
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
                                        action: function(dialogRef){dialogRef.close();}
                                    }]
                    });                                                                															   
                }
           }
        });
  }                                
}); 