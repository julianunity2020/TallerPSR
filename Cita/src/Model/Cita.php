<?php

namespace Model;

class Cita
{
	private int $numero;
	private int $tipo;
	private float $tarifa;
	private float $valorFinal;

	public function __construct($numero, $tipo, $tarifa)
	{
		$this->numero = $numero;
		$this->tipo = $tipo;
		$this->tarifa = $tarifa;
		$this->valorFinal = 0;
	}

	public function getNumero()
	{
		return $this->numero;
	}

	public function getTipo()
	{
		if ($this->tipo >= 1 && $this->tipo <= 3) {
			return "General";
		}

		if ($this->tipo === 4 || $this->tipo === 5) {
			return "Especialista";
		}

		return "El tipo de cita ingresado es incorrecto";
	}

	public function getTarifa()
	{
		return $this->tarifa;
	}

	public function getValorfinal()
	{
		if ($this->tipo >= 1 && $this->tipo <= 3) {
			return $this->tarifa * 0.5;
		}

		if ($this->tipo === 4 || $this->tipo === 5) {
			return $this->tarifa * 1.5;
		}

		return 0;
	}
}
