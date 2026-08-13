@extends('layouts.app')

@section('content')
    <div class="main">
        <div class="main-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="panel">
                            <div class="panel-heading">
                                Tambah Menu
                            </div>
                            <div class="panel-body">
                                <form-menu :is-edit="false"></form-menu>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop