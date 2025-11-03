<body>
    @include('layouts.header')
    
        <div class="container mt-5 mb-5">
            <h1>Detail Aktivitas</h1>
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">{{ $aktivitas->nama_aktivitas }}</h5>
                    <p class="card-text"><strong>Deskripsi:</strong> {{ $aktivitas->deskripsi }}</p>
                    <p class="card-text"><strong>Tanggal:</strong> {{ $aktivitas->tanggal }}</p>
                    <p class="card-text"><strong>Status:</strong> 
                        @if($aktivitas->status)
                            Selesai
                        @else
                            Belum Selesai
                        @endif
                    </p>
                    <a href="{{ route('aktivitas') }}" class="btn btn-secondary">Kembali</a>
                    <a href="{{ route('aktivitas.edit', $aktivitas->id) }}" class="btn btn-primary">Edit</a>
                    <form action="{{ route('aktivitas.destroy', $aktivitas->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus aktivitas ini?')">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    @include('layouts.footer')
</body>