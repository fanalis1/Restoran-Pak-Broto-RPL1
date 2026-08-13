@extends('layouts.app')

@section('content')
    <div class="main">
        <div class="main-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="panel">
                            <div class="panel-heading">
                                Ubah Password
                            </div>
                            <div class="panel-body">
                                <form-ubah-password :data="{{ $user->toJson() }}"></form-ubah-password>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop