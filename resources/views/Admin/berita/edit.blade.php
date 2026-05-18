@include('admin.layouts.meta')
  <body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <!--begin::App Wrapper-->
    <div class="app-wrapper">
      <!--begin::Header-->
      @include('admin.layouts.header')
      @include('admin.layouts.sidebar')
      <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h3 class="mb-0">Dashboard</h3>
              </div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                  <li class="breadcrumb-item"><a href="#">Home</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                </ol>
              </div>
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content Header-->
        <!--begin::App Content-->
        <div class="app-content">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between">
                                <h4>Kategori</h4>

                                </div>
                                <div class="card-body">
                                    <form method="POST" action="{{ route('berita.update', $berita->id) }}" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="mb-3">
                                            <label>Nama kategori</label>
                                            <select name="kategori_id" class="form-control">
                                                @foreach($kategori as $item)
                                                <option value="{{ $item->id}}"
                                                {{ $item->id == $berita->kategori_id ? 'selected': ''}}>
                                                    {{ $item->nama_kategori }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label>Judul Berita</label>
                                            <input type="text" name="judul_berita" value="{{ $berita->judul_berita }}" class="form-control">
                                        </input>
                                        </div>
                                        <div class="mb-3">
                                            <label>Isi Berita</label>
                                            <textarea name="isi_berita" id="" class="form-control">{{ $berita->isi_berita}}</textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label>Gambar Lama</label>
                                            <img src="{{ asset ('uploads/' .$berita->gambar) }}" alt="" width="150">
                                        </div>
                                        <div class="mb-3">
                                            <label>Gambar Berita</label>
                                            <input type="file" name="gambar" id="gambars" class="form-control">
                                        </div>

                                        <img id="preview" width="120" class="mt-3">

                                            <button class="btn btn-primary">Simpan</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--end::App Content-->
      </main>
     @include('admin.layouts.footer')
    </div>
    @include('admin.layouts.js')