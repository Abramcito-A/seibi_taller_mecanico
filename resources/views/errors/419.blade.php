@extends('layouts.error')

@section('code', '419')
@section('title', 'La página expiró')
@section('tone', 'warning')
@section('icon', 'clock')
@section('illustration_label', 'Reloj: la página expiró')
@section('message', 'Por seguridad, el formulario estuvo abierto demasiado tiempo y no se guardó. Vuelve atrás, recarga la página y envíalo de nuevo.')
@section('hint', 'Si vuelve a ocurrir, cierra sesión e inicia de nuevo.')
