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

            <!-- Default box -->
            <div class="card">

                <div class="card-header ">
                    <h3 class="card-title">{{ $title }}</h3>
                    <div class="card-tools">
                        <a href="{{ route('produkKami') }}" class="btn btn-block btn-success"><i
                                class="fa fa-arrow-left"></i>
                            Kembali</a>
                    </div>
                </div>
                <form action="{{ route('editProsesProdukKami') }}" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="{{ $detail->id }}">
                    <input type="hidden" name="produk_image_old" value="{{ $detail->produk_image }}">
                    @method('POST')
                    @csrf
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        @session('success')
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endsession
                        <div class="form-group">
                            <label>Kategori</label>
                            <select name="kategori_id" class="form-control" id="">
                                <option value=""></option>
                                @foreach ($rs_kategori as $item)
                                    <option value="{{ $item->id }}" @selected($item->id == old('kategori_id', $detail->kategori_id))>
                                        {{ $item->kategori_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Nama Produk</label>
                                    <input name="produk_name" value="{{ old('produk_name', $detail->produk_name) }}"
                                        class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Rating Produk</label>
                                    <input type="number" name="produk_rating"
                                        value="{{ old('produk_rating', $detail->produk_rating) }}" class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Harga Produk</label>
                                    <input type="number" name="produk_harga"
                                        value="{{ old('produk_harga', $detail->produk_harga) }}" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Ukuran Produk</label>
                                    <input name="produk_ukuran" value="{{ old('produk_ukuran', $detail->produk_ukuran) }}"
                                        class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Deskripsi</label>
                            <textarea name="produk_deskripsi" id="" cols="10" rows="3" class="form-control">{{ old('produk_deskripsi', $detail->produk_deskripsi) }}</textarea>
                        </div>
                        <div class="form-group">
                            <label>Gambar Awal</label>
                            <input type="file" value="{{ old('file_title') }}" multiple name="file_title"
                                class="form-control" placeholder="Icon">
                            <label class="d-block">Daftar Gambar</label>
                            <div class="row">
                                <div class="position-relative" style="height: 150px; width: 150px">
                                    <img class="img-fluid img-thumbnail"
                                        src="{{ asset('image/produk_kami/title/' . $detail->produk_image) }}"
                                        alt="{{ $detail->produk_image }}" style="height: 100%; width: 100%">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Gambar Lainnya</label>
                            <input type="file" value="{{ old('file') }}" multiple name="file[]" class="form-control"
                                placeholder="Icon">
                        </div>
                        <div class="form-group">
                            <label class="d-block">Daftar Gambar</label>
                            <div class="row">
                                @foreach ($rs_image as $img)
                                    <div class="position-relative" style="height: 150px; width: 150px">
                                        <img class="img-fluid img-thumbnail"
                                            src="{{ asset($img->image_path . '/' . $img->image_name) }}"
                                            alt="{{ $img->image_name }}" style="height: 100%; width: 100%">
                                        <div class="position-absolute" style="top: 5px; right: 20px; cursor: pointer;"><a
                                                onclick="return confirm('Apakah anda yakin akan menghapus data ini ?')"
                                                href="{{ route('hapusImage', ['id' => $img->id]) }}"><i
                                                    class="fa fa-times text-danger"></i></a></div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <!-- /.card-body -->
                    <div class="card-footer clearfix">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
                <!-- /.card-footer-->
            </div>
            <!-- /.card -->

        </section>
        <!-- /.content -->
    </div>
@endsection
