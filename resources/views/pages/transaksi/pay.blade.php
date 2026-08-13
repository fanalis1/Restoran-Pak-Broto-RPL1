@extends('layouts.app')

@section('content')
    <div class="main">
        <div class="main-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="panel">
                            <div class="panel-heading">
                                Bayar Transaksi
                            </div>
                            <div class="panel-body">
                                <bayar-transaksi :data="{{ $data->toJson() }}"></bayar-transaksi>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop