@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="form-group mb-2">
                    <a href="{{ url('kategoris/form/new') }}" class="btn btn-secondary">+ Kategori Baru</a>
                </div>
                <div class="card">
                    <div class="card-header">Daftar Kategori

                    </div>

                    <div class="card-body">
                        @include('kategories.index.filter')
                        <div style="margin-top: 4 ">
                            <button id="btn-export-pdf" class="btn btn-danger"> PDF</button>
                            {{-- <a href="{{ }}" class="btn btn-secondary">Export Excel</a> --}}
                        </div>
                        @include('kategories.index.table')
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    @include('kategories.index.js')
@endsection
