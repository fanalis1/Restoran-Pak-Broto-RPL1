@extends('layouts.app')

@section('content')
    <div class="main">
        <div class="main-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="panel">
                            <div class="panel-heading">
                                <div class="panel-title">Bahan Baku</div>
                            </div>
                            <div class="panel-body">
                                <div class="row">
                                    <div class="col-md-6"></div>
                                    <div class="col-md-6" style="text-align: right">
                                        <a class="btn btn-primary" href="/bahan-baku/create">Tambah Bahan Baku</a>
                                    </div>
                                </div>
                                <br />
                                <index-bahan-baku :data="{{ $data->toJson() }}"></index-bahan-baku>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop