@extends('layouts.app')

@section('content')
    <div class="main">
        <div class="main-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="panel">
                            <div class="panel-heading">
                                Tambah Bahan Baku
                            </div>
                            <div class="panel-body">
                                <form-bahan-baku :is-edit="false"></form-bahan-baku>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop