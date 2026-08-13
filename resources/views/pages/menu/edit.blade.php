@extends('layouts.app')

@section('content')
    <div class="main">
        <div class="main-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="panel">
                            <div class="panel-heading">
                                Ubah Menu
                            </div>
                            <div class="panel-body">
                                <form-menu :is-edit="true" :data="{{ json_encode($menu) }}"></form-menu>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop