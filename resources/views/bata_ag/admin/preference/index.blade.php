@extends('template.base.base')
@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>{{ $title }}</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active">Blank Page</li>
                        </ol>
                    </div>
                </div>
            </div><!-- /.container-fluid -->
        </section>
        <!-- Main content -->
        <section class="content">
            @session('success')
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endsession
            @session('error')
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endsession
            <!-- Default box -->
            <div class="card">
                <div class="card-header ">
                    <h3 class="card-title">{{ $title }}</h3>
                    <div class="card-tools">
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr class="text-center">
                                <th width="5%">No</th>
                                <th>Nama</th>
                                <th style="width: 40%">Value</th>
                                <th style="width: 10%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $no = 1;
                            @endphp
                            @foreach ($rs_pref as $key => $pref)
                                <tr>
                                    <td class="text-center">{{ $no++ }}</td>
                                    <td>{{ $pref->pref_name }}</td>
                                    <td>{{ Str::limit($pref->pref_value, 200) }}</td>
                                    <td class="text-center">
                                        <a href="javascript:;" class="btn btn-sm btn-warning edit-pref"
                                            data-id="{{ $pref->id }}"><i class="fa fa-pen"></i></a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <!-- /.card-body -->
                    <div class="card-footer clearfix">

                    </div>
                    <!-- /.card-footer-->
                </div>
                <!-- /.card -->
        </section>
        <!-- /.content -->
    </div>
    <div class="modal fade" id="modal-edit">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form action="{{ route('editProsesGalery') }}" method="POST" enctype="multipart/form-data">
                    @method('POST')
                    @csrf
                    <input type="hidden" value="" name="id" id="edit-id">
                    <div class="modal-header">
                        <h4 class="modal-title">Ubah Preference</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Nama</label>
                            <input name="pref_name" value="{{ old('pref_name') }}" id="edit-pref_name" class="form-control"
                                readonly>
                        </div>
                        <div class="form-group">
                            <label>Value</label>
                            <textarea name="pref_value" class="form-control" value="{{ old('pref_value') }}" id="edit-pref_value" rows="5"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>

@endsection
@section('javascript')
    <script>
        $(".edit-pref").on("click", function() {
            const id = $(this).data('id');
            $.ajax({

                url: "{{ route('editPref') }}",
                type: "POST",
                cache: false,
                data: {
                    "id": id,
                    "_token": "{{ csrf_token() }}"
                },
                success: function(response) {
                    console.log(response.data.pref_name)
                    if (response.success) {
                        $('#edit-id').val(response.data.id);
                        $('#edit-pref_name').val(response.data.pref_name);
                        $('#edit-pref_value').val(response.data.pref_value);
                        $('#modal-edit').modal('show');
                    } else {
                        alert(response.message);
                    }
                },
                error: function(error) {}

            });
        });
    </script>
@endsection
