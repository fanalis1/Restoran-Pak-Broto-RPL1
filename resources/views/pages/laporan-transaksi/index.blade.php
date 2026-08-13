@extends('layouts.app')

@section('content')
    <div class="main">
        <div class="main-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="panel">
                            <div class="panel-heading">
                                <div class="panel-title">Laporan Transaksi</div>
                            </div>
                            <div class="panel-body">
                                <index-laporan-transaksi :data="{{ $data->toJson() }}"></index-laporan-transaksi>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop