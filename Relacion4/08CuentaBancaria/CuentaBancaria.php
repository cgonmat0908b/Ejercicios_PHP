<?php 

    declare(strict_types = 1);

    class CuentaBancaria{

        private string $numCuenta;
        private string $titular;
        private float $saldo;
        private int $numOperaciones;

        // Constructor
        public function __construct(string $numCuenta,string $titular){
            $this->numCuenta = $numCuenta;
            $this->titular = $titular;
            $this->saldo = 0.0;
            $this->numOperaciones = 0;
        }

        // Destructor
        public function __destruct(){
            echo "Destruyendo objeto: $this->numCuenta";
        }

        // toString
        public function __toString(){
            return "{Número de cuenta: $this->numCuenta, Titular: $this->titular, Saldo: $this->saldo, Número de operaciones: $this->numOperaciones}";
        }

        // Depositar dinero
        public function depositar(float $cantidad){
            if($cantidad <= 0){
                throw new InvalidArgumentException("No se puede depositar 0 o menos euros.");
            }
            $this->saldo += $cantidad;
            $this->numOperaciones++;
        }

        // Extraer dinero
        public function extraerDinero(float $cantidad){
            if($cantidad <= 0){
                throw new InvalidArgumentException("No se puede extraer 0 o menos euros.");
            }
            $this->saldo -= $cantidad;
            $this->numOperaciones++;
        }

        // Transferir dinero
        public function transferirDinero(CuentaBancaria $aTransferir, float $cantidad){
            if($cantidad <= 0){
                throw new InvalidArgumentException("No se puede transferir 0 o menos euros.");
            }
            $this->extraerDinero($cantidad);
            $aTransferir->depositar($cantidad);
        }

    }

?>