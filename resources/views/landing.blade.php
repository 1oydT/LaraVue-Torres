@extends('layouts.app')

@section('content')
<h1 class="text-4xl font-bold mb-4">Welcome to Our Site</h1>
<p class="mb-6">This is the landing page powered by Laravel + Vue.</p>

<div id="vue-component">
    <hello-component></hello-component>
</div>
@endsection
