@extends('layouts.app')

@section('content')
    <div class="main">
        <div class="main-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="panel">
                            <div class="panel-heading">
                                Ubah Bahan Baku
                            </div>
                            <div class="panel-body">
                                <form-bahan-baku :is-edit="true" :data="{{ json_encode($bahan_baku) }}"></form-bahan-baku>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop