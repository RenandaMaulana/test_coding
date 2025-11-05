@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="form-group mb-2">
                    <a href="{{ url('master-items/form/new') }}" class="btn btn-secondary">+ Master Items Baru</a>
                </div>
                <div class="card">
                    <div class="card-header">Daftar Master Items

                    </div>

                    <div class="card-body">
                        @include('master_items.index.filter')
                        <div style="margin-top: 4 ">
                            <button id="btn-export-pdf" class="btn btn-danger"> PDF</button>
                            <a href="{{ url('/master-items/export-excel') }}" class="btn btn-secondary">Export Excel</a>
                        </div>
                        @include('master_items.index.table')
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    @include('master_items.index.js')
@endsection
