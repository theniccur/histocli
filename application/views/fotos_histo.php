<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
	<div id="wrapper">             
            <div id="page-wrapper">                    
                <div class="panel panel-default" id="anamnesis">
                    <div class="panel-heading">
                        <h4><span id="Fotos de "></span></h4>
                    </div>
                    <div class="panel-body">
                        <div class="row">
                                <?php
                                   if(count($fotos) == 0){
                                    echo "<tr>";
                                    echo "<td valign='top' colspan='4' class='dataTables_empty'>No se tomaron fotos </td>";
                                    echo "</tr>";
                                   } else{
                                            foreach ($fotos as $value) {
                                                echo "<div class='col-xs-6 col-md-3'>";
                                                echo    "<a href='#' class='thumbnail'>";
                                                echo        "<img src='".$value.source."' alt='".$value.source."'>";
                                                echo    "</a>";
                                                echo "</div>";
                                                }; 
                                    }
                                ?>
                        </div>
                    </div>
                    <div class="panel-footer">
                        <button id="btnVolver" type="button" class="btn btn-primary" onclick='location.replace(document.referrer)'>Volver</button>
                    </div>                                
                </div>                 
            </div>
        </div>
    </body>
</html>