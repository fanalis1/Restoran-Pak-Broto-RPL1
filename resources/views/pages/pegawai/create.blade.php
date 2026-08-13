@extends('layouts.app')

@section('content')
    <div class="main">
        <div class="main-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="panel">
                            <div class="panel-heading">
                                Tambah Pegawai
                            </div>
                            <div class="panel-body">
                                <form-pegawai :is-edit="false"></form-pegawai>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop