@extends('layouts.error')

@section('code', '429')
@section('title', 'Demasiadas solicitudes')
@section('tone', 'warning')
@section('icon', 'clock')
@section('illustration_label', 'Reloj: espera antes de reintentar')
@section('message', 'Se hicieron muchas solicitudes en poco tiempo. Espera un minuto y vuelve a intentarlo.')
@section('hint', 'Este límite protege las cuentas del taller contra intentos automatizados.')
