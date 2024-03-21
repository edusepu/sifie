<?php
include_once '../bd/conexion.php';

$objeto = new Conexion();
$conexion = $objeto->Conectar();
// Recepción de los datos enviados mediante POST desde el JS

$fechaElevar = (isset($_POST['fechaElevar'])) ? $_POST['fechaElevar'] : '';
$idPlanilla = (isset($_POST['idPlanilla'])) ? $_POST['idPlanilla'] : '';


//$opcion=1;
$estado = (isset($_POST['estado'])) ? $_POST['estado'] : '';
$opcion = (isset($_POST['opcion'])) ? $_POST['opcion'] : '';
$cer = (isset($_POST['cer'])) ? $_POST['cer'] : '';

$idPlanilla = (isset($_POST['idPlanilla'])) ? $_POST['idPlanilla'] : '';


switch ($opcion) {
    case 1: //Elevar al J GU
        $aux = (isset($_POST['aux'])) ? $_POST['gradoAux']." ".$_POST['aux'] : '';

        $consulta = "UPDATE registroplanillas SET estado=2, auxGu='$aux' WHERE idPlanilla='$idPlanilla' and fecha='$fechaElevar' ";
        $resultado = $conexion->prepare($consulta);
        $resultado->execute();
        $data = $resultado->fetchAll(PDO::FETCH_ASSOC);
        break;
    case 2: //Elevar al OF Ser
        $jGu = (isset($_POST['jGu'])) ? $_POST['gradoJ']." ".$_POST['jGu'] : '';

        $consulta = "UPDATE registroplanillas SET estado=3, jGu='$jGu' WHERE idPlanilla='$idPlanilla' and fecha='$fechaElevar' ";
        $resultado = $conexion->prepare($consulta);
        $resultado->execute();
        $data = $resultado->fetchAll(PDO::FETCH_ASSOC);
        break;
    case 3: //Elevar al J Dpto Apoyo
        $ofSer = (isset($_POST['ofSer'])) ? $_POST['gradoOf']." ".$_POST['ofSer'] : '';
        var_dump($ofSer);
      /*   $consulta = "UPDATE registroplanillas SET estado=4, ofSer='$ofSer', observacion='' WHERE idPlanilla='$idPlanilla' and fecha='$fechaElevar' ";
        $resultado = $conexion->prepare($consulta);
        $resultado->execute();
        $data = $resultado->fetchAll(PDO::FETCH_ASSOC); */
        break;
    case 4: //Elevar al Vicedecano
        $ofSer = (isset($_POST['ofSer'])) ? $_POST['gradoOf']." ".$_POST['ofSer'] : '';
        var_dump($ofSer);
        if($ofSer == ''){var_dump("en blanco");
                        $consulta = "UPDATE registroplanillas SET estado=5, observacion='' WHERE idPlanilla='$idPlanilla' and fecha='$fechaElevar' ";
        }else{
            $consulta = "UPDATE registroplanillas SET estado=5, ofSer='$ofSer', observacion='' WHERE idPlanilla='$idPlanilla' and fecha='$fechaElevar' ";
            var_dump("guarda");
        }
     /*    $resultado = $conexion->prepare($consulta);
        $resultado->execute();
        $data = $resultado->fetchAll(PDO::FETCH_ASSOC); */
        break;
    case 5: //ELEVAR AL DECANO
        $ofSer = (isset($_POST['ofSer'])) ? $_POST['gradoOf']." ".$_POST['ofSer'] : '';
        var_dump($ofSer);
        if($ofSer == ''){
            $consulta = "UPDATE registroplanillas SET estado=6, observacion='' WHERE idPlanilla='$idPlanilla' and fecha='$fechaElevar' ";
        }else{
            $consulta = "UPDATE registroplanillas SET estado=6, ofSer='$ofSer', observacion='' WHERE idPlanilla='$idPlanilla' and fecha='$fechaElevar' ";
        }

      /*   $resultado = $conexion->prepare($consulta);
        $resultado->execute();
        $data = $resultado->fetchAll(PDO::FETCH_ASSOC); */
        break;
    case 6: //Finalizar
        $consulta = "UPDATE registroplanillas SET estado=10, observacion='DECANO DE LA FIE' WHERE idPlanilla='$idPlanilla' and fecha='$fechaElevar' ";
        $resultado = $conexion->prepare($consulta);
        $resultado->execute();
        $data = $resultado->fetchAll(PDO::FETCH_ASSOC);
        break;
}
switch ($cer) {
    case 5:
        $consulta = "UPDATE registroplanillas SET estado=10, observacion='VICEDECANO DE LA FIE' WHERE idPlanilla='$idPlanilla' and fecha='$fechaElevar' ";
        $resultado = $conexion->prepare($consulta);
        $resultado->execute();
        $data = $resultado->fetchAll(PDO::FETCH_ASSOC);
        break;
    case 6: //Finalizar
        $consulta = "UPDATE registroplanillas SET estado=10, observacion='DECANO DE LA FIE' WHERE idPlanilla='$idPlanilla' and fecha='$fechaElevar' ";
        $resultado = $conexion->prepare($consulta);
        $resultado->execute();
        $data = $resultado->fetchAll(PDO::FETCH_ASSOC);
        break;

}

//print json_encode($data, JSON_UNESCAPED_UNICODE); //enviar el array final en formato json a JS
$conexion = NULL;
header("Location:../index.php");
