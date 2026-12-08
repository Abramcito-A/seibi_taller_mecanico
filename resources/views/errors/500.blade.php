@extends('layouts.error')

@section('code', '500')
@section('title', 'Ocurrió un error inesperado')
@section('icon', 'server-crash')
@section('illustration_label', 'Servidor con falla: error inesperado')
@section('message', 'Algo falló de nuestro lado y la operación no se completó. El error quedó registrado; inténtalo de nuevo en unos minutos.')
@section('hint', 'Si el problema continúa, avisa al administrador del taller e indica qué estabas haciendo.')
