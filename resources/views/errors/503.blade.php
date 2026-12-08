@extends('layouts.error')

@section('code', '503')
@section('title', 'SEIBI está en mantenimiento')
@section('tone', 'info')
@section('icon', 'wrench')
@section('illustration_label', 'Herramienta: sistema en mantenimiento')
@section('message', 'Estamos actualizando el sistema. Vuelve a intentarlo en unos minutos.')
@section('hint', 'Tus datos están a salvo; el servicio se restablece en cuanto termine la actualización.')
