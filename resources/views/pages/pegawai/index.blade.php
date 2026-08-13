@extends('layouts.app')

@section('content')
    <div class="main">
        <div class="main-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="panel">
                            <div class="panel-heading">
                                <div class="panel-title">Pegawai</div>
                            </div>
                            <div class="panel-body">
                                <div class="row">
                                    <div class="col-md-6"></div>
                                    <div class="col-md-6" style="text-align: right">
                                        <a class="btn btn-primary" href="/pegawai/create">Tambah Pegawai</a>
                                    </div>
                                </div>
                                <br />
                                <index-pegawai :data="{{ $data->toJson() }}"></index-pegawai>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop