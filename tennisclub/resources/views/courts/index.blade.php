@extends('layouts.app')

@section('content')
    <section class="content-header">
        <h1 class="pull-left">Courts</h1>
        <h1 class="pull-right">
            <a class="btn btn-primary pull-right"
               href="{{ route('courts.create') }}">Add New</a>
        </h1>
    </section>

    <div class="content">
        @include('flash::message')

        <div class="clearfix"></div>

        <div class="box box-primary">
            <div class="box-body">
                @include('courts.table')
            </div>
        </div>
    </div>
@endsection