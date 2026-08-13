@extends('layouts.app')

@section('content')
    <div class="main">
        <div class="main-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="panel">
                            <div class="panel-heading">
                                <div class="panel-title">Laporan Monitoring Bahan Baku</div>
                            </div>
                            <div class="panel-body">
                                <index-laporan-monitoring-bahan-baku :data="{{ $data->toJson() }}"></index-laporan-monitoring-bahan-baku>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop