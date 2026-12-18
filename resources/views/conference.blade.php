<?php

/*

  type: layout

  content_type: static

  name: Conference

  position: 2

  description: Leadership conference

*/

?>

@extends('templates.base::layouts.master')

@section('content')

    <div class="edit" data-layout-container field="content" rel="content">
        @include('templates.tony::partials.conference')
    </div>

@endsection
