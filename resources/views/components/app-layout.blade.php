@extends('layouts.app')

@section('header')
    {{ $header ?? '' }}
@endsection

@section('slot')
    {{ $slot }}
@endsection
