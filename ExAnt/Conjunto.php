<?php
class Conjunto
{
    private array $set;
    private int $maxItems;
    private int $items;

    public function __construct(int $maxItems)
    {
        $this->set = [];
        $this->items = 0;
        $this->maxItems = $maxItems;
    }

    public function __destruct()
    {
        // No hay recursos externos que liberar
        $this->set = [];
        $this->items = 0;
    }

    public function __toString(): string
    {
        return '{' . implode(', ', $this->set) . '}';
    }

    // Devuelve false si el elemento ya está o el conjunto está lleno
    public function incluir(int $elemento): bool
    {
        if ($this->incluido($elemento) || $this->items >= $this->maxItems) {
            return false;
        }
        $this->set[] = $elemento;
        $this->items++;
        return true;
    }

    public function incluido(int $elemento): bool
    {
        return in_array($elemento, $this->set, true);
    }

    public function interseccion(Conjunto $otro): Conjunto
    {
        $resultado = new Conjunto($this->maxItems);
        foreach ($this->set as $elemento) {
            if ($otro->incluido($elemento)) {
                $resultado->incluir($elemento);
            }
        }
        return $resultado;
    }

    public function union(Conjunto $otro): Conjunto
    {
        $resultado = new Conjunto($this->maxItems + $otro->maxItems);
        foreach (array_merge($this->set, $otro->set) as $elemento) {
            $resultado->incluir($elemento); // incluir() ya evita repetidos
        }
        return $resultado;
    }

    // Elementos NO comunes (diferencia simétrica), como pide el enunciado
    public function diferencia(Conjunto $otro): Conjunto
    {
        $resultado = new Conjunto($this->maxItems + $otro->maxItems);
        foreach ($this->set as $elemento) {
            if (!$otro->incluido($elemento)) {
                $resultado->incluir($elemento);
            }
        }
        foreach ($otro->set as $elemento) {
            if (!$this->incluido($elemento)) {
                $resultado->incluir($elemento);
            }
        }
        return $resultado;
    }
}
