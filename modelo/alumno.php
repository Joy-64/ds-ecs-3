<?php

class Alumno
{
    public $Nombre;
    public $Apellido;
    public $Carrera;

    public function MostrarAlumno(){
        echo 'Nombre: '.$this->Nombre .  '<br>';
        echo 'Apellido: '.$this->Apellido .  '<br>';

        echo '-------------<br>';
        echo 'Direccion= ' . '<br>';
        echo 'Calle: '. $this->Carrera->Facultad->Direccion->Calle .  '<br>';
        echo 'Numero: '. $this->Carrera->Facultad->Direccion->Numero .  '<br>';
        echo 'Ciudad: '.$this->Carrera->Facultad->Direccion->Ciudad .  '<br>';

         echo '-------------<br>';
        echo 'Facultad= ' . '<br>';
        echo 'Nombre: '. $this->Carrera->Facultad->Nombre .  '<br>';
        

        echo '-------------<br>';
        echo 'Carrera= ' . '<br>';
        echo 'Nombre: '. $this->Carrera->Nombre .  '<br>';
        echo 'Duracion: '.$this->Carrera->Duracion .  '<br>';
   
    }
}