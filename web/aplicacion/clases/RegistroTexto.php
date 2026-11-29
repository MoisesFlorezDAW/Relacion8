<?php

class RegistroTexto
{
    private string $cadena;
    private DateTime $fechaHora;

    /**
     * Crea el registro con la hora actual del sistema.
     *
     * @param string $cadena Texto a registrar
     */
    public function __construct(string $cadena)
    {
        $this->cadena = $cadena;
        $this->fechaHora = new DateTime();
    }

    /**
     * Bloquea la creación de propiedades dinámicas.
     *
     * @param string $nombre Nombre de la propiedad
     * @param mixed $valor Valor que se intentaba asignar
     */
    public function __set(string $nombre, mixed $valor): void
    {
        throw new Error("No se permite crear la propiedad dinamica '" . $nombre . "'");
    }

    /**
     * @return string El texto registrado
     */
    public function getCadena(): string
    {
        return $this->cadena;
    }

    /**
     * @return DateTime Fecha y hora en que se creó el registro
     */
    public function getFechaHora(): DateTime
    {
        return $this->fechaHora;
    }

    /**
     * @return string El texto y la fecha con formato "texto - dd/mm/aaaa hh:mm:ss"
     */
    public function __toString(): string
    {
        return $this->cadena . " - " . $this->fechaHora->format('d/m/Y H:i:s');
    }
}