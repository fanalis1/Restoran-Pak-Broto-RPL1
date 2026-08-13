@extends('layouts.app')

@section('content')
    <div class="main">
        <div class="main-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="panel">
                            <div class="panel-heading">
                                Ubah Pegawai
                            </div>
                            <div class="panel-body">
                                <form-pegawai :is-edit="true" :data="{{ json_encode($pegawai) }}"></form-pegawai>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop