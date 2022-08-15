<?php
/*
UploadiFive
Copyright (c) 2012 Reactive Apps, Ronnie Garcia
*/

/*
IMPORTANT: This script requires the PHP GD library
*/

// Set the uplaod directory
$uploadDir = '/histocli/fotos/';

if (!empty($_FILES)) {

	$fileData = $_FILES['fotos'];
       
       // echo '<pre>';
       // var_dump($fileData);
        //exit;
	               
	if ($fileData) {
		$tempFile   = $fileData['tmp_name'][0];
		$uploadDir  = $_SERVER['DOCUMENT_ROOT'] . $uploadDir;
		$targetFile = $uploadDir . $fileData['name'][0];
        if (file_exists($targetFile)) {
            echo "El nombre de archivo ya existe";            
        } else {
            move_uploaded_file($tempFile, $targetFile);
            echo 1;
        }
		
	}
}
?>