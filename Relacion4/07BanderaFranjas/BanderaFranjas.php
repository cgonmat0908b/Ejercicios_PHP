<?php 

    declare(strict_types =1);

    class BanderaFranjas{
        
        public string $orientacion;
        public array $franjasColores;
        public string $nombre;

        // Constructor
        public function __construct(string $orientacion, array $franjasColores){
            $this->orientacion = $orientacion;
            $this->franjasColores = $franjasColores;
            $this->nombre = "Sin adscripción";
        }

        // Destructor
        public function __destruct(){
            return "Destruyendo objeto: $this->nombre";
        }

        // toString
        public function __toString(){
            return "{Orientación de la bandera: $this->orientacion, Colores de la bandera: " . implode(", ", $this->franjasColores) . " Nombre del pais/org: $this->nombre}";
        }

        // compararBanderas
        public function compararBanderas(BanderaFranjas $banderaComparar){
            return ($this->orientacion != $banderaComparar->orientacion
            && $this->franjasColores != $banderaComparar->franjasColores
            && $this->nombre != $banderaComparar->nombre);
        }

        // franajasIdenticas
        public function compararFranjas(BanderaFranjas $banderaComparar){
            $igualesFranjas = ($this->franjasColores == $banderaComparar->franjasColores);
            $mensaje = "";

            if($igualesFranjas){
                if($this->orientacion == $banderaComparar->orientacion){
                    $mensaje = "Tienen las mismas franjas y orientación";
                }else{
                    $mensaje = "Tienen las mismas franjas pero no orientación";
                }
            }
            return $mensaje; 
        }

        // Invertir Colores
        public function invertirFranjas(){
            $this->franjasColores = array_reverse($this->franjasColores);
        }

        // Invertir orientación
        public function cambiarOrientacion(){
            if($this->orientacion == "horizontal"){
                $this->orientacion = "vertical";
            }else{
                $this->orientacion = "horizontal";
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <?php  
    
        // Creación de objeto
        $bandera1 = new BanderaFranjas("horizontal",["azul","verde","amarillo"]);
    
        // Mostrar datos del objeto
        echo "<p>$bandera1</p>";

        // Segunda bandera
        $bandera2 = new BanderaFranjas("vertical",["azul","verde","amarillo"]);
    
        // Mostrar datos del objeto
        echo "<p>$bandera2</p>";

        // Son iguales?
        if($bandera1->compararBanderas($bandera2)){
            $mensaje = "Son iguales";
        }else{
            $mensaje = "No son iguales";
        }
        
        echo "<p>$mensaje</p>";

        // Mismos colores diferente orientación
        echo "<p>Tienes los mismos colores y diferente orientación?";
        echo "<p>" .$bandera1->compararFranjas($bandera2) . "</p>";

        // Bandera 1 colores invertidos
        echo "<p>Invertir colores de la primera bandera:</p>";
        $bandera1->invertirFranjas();
        echo "<p>$bandera1</p>";

        // Invertir orientación
        echo "<p>Invertir orientación:</p>";
        $bandera1->cambiarOrientacion();
        echo "<p>$bandera1</p>";

    ?>

</body>

</html>