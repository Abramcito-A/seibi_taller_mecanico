@extends('layouts.error')

@section('code', '403')
@section('title', 'Acceso no autorizado')
@section('icon', 'lock-keyhole')
@section('illustration_label', 'Vehículo protegido: acceso restringido')
@section('message', 'Esta sección está fuera de los permisos de tu perfil. Regresa a tu panel para continuar trabajando en SEIBI.')
@section('hint', 'Si necesitas acceso a esta sección, solicita ayuda al administrador del taller.')
