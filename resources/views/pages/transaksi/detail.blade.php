@extends('layouts.app')

@section('content')
    <div class="main">
        <div class="main-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="panel">
                            <div class="panel-heading">
                                Detail Transaksi
                            </div>
                            <div class="panel-body">
                                <detail-transaksi :user="{{ auth()->user()->toJson() }}" :data="{{ $data->toJson() }}"></detail-transaksi>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop