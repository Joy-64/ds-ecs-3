<?php

require_once 'modelo/alumno.php';
require_once 'modelo/carrera.php';
require_once 'modelo/direccion.php';
require_once 'modelo/facultad.php';


$d=new Direccion();
$d->Calle = 'Calle Falsa';
$d->Numero = '55555';
$d->Ciudad = 'Rosario';

$f=new Facultad();
$f->Nombre = 'Fooo';
$f->Direccion = $d;

$c=new Carrera();
$c->Nombre = 'Historia';
$c->Duracion = '3 años';
$c->Facultad = $f;

$a=new Alumno();
$a->Nombre = 'Vir';
$a->Apellido = 'Rivas';
$a->Carrera = $c;

$a->MostrarAlumno();