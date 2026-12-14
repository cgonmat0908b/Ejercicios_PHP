<?php 

    declare(strict_types =1);

    class Restaurante{
        // Atributos
        public array $ratings;
        private static int $numeroRest = 0;

        // Constructor
        public function __construct(private string $nombre, private string $tipoCocina){
            $this->nombre = $nombre;
            $this->tipoCocina = $tipoCocina;
            $this->ratings = [];
            self::$numeroRest++;
        }

        // Destructor
        public function __destruct(){
            echo "Destruyendo objeto: {$this->nombre}\n";
        }

        // toString
        public function __toString(){
            return "{Nombre: $this->nombre, Tipo de cocina: $this->tipoCocina, Ratings: " . implode(", ",$this->ratings) . "}";
        }

        // Número de ratings
        public function numRatings(){
            return count($this->ratings);
        }

        // Añadir un rating
        public function anyadirRating(int $rating){
            array_push($this->ratings, $rating);
        }

        // Añadir un rating
        public function anyadirRatings(array $pRatings){
            for($i = 0; $i < count($pRatings); $i++){
                array_push($this->ratings,$pRatings[$i]);
            }
        }   
        
        // Calcular rating medio
        public function ratingMedio(){
            $acum = 0;
            for($i = 0; $i < count($this->ratings); $i++){
                $acum += $this->ratings[$i];
            }

            return $acum / count($this->ratings);
        }

        // Getters 

        public function getNombre(){
            return $this->nombre;
        }

        public function getTipoCocina(){
            return $this->tipoCocina;
        }

        public function getRatings(){
            return $this->ratings;
        }

        // Setters
        public function setNombre(string $nombre){
            $this->nombre = $nombre;
        }

        public function setTipoCocina(string $tipoCocina){
            $this->tipoCocina = $tipoCocina;
        }

        public function setRatings(array $ratings){
            $this->ratings = $ratings;
        }

        public static function totalRests(){
            return self::$numeroRest;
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
    
        // Pruebas con objeto
        $rest1 = new Restaurante("Comidas Paco", "Mejicano");

        // Mostrar valores 
        echo "<p>Primer restaurante: $rest1</p>";

        // Añadir 1 rating
        $rest1->anyadirRating(5);

        // Mostrar valores tras añadir un rating
        echo "<p>Tras añadirle un rating de 5: $rest1</p>";
    
        // Añadir 4 ratings
        $rest1->anyadirRatings([4,3,1,2]);

        // Mostrar valores tras añadir 4 ratings
        echo "<p>Tras añadirle 4 ratings: $rest1</p>";

        // Media de ratings
        $media = $rest1->ratingMedio();

        // Mostrar media de ratings
        echo "<p>Media de ratings: $media</p>";

        // Crear segundo restaurante
        $rest2 = new Restaurante("Comidas Pepe","Chino");

        // Mostrar valores 
        echo "<p>Segundo restaurante: $rest2</p>";

        // Número de restaurantes creados
        echo "<p>Número de restaurantes creados: " . Restaurante::totalRests() . "</p>";
    ?>
    
</body>

</html>