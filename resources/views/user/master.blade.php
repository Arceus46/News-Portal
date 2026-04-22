<!DOCTYPE html>
<html lang="en">

<body>
    @include('user.layout.head')
    @include('user.layout.header')

    <div class="container">
        <div class="row">

            {{-- KONTEN KIRI --}}
            <div class="col-lg-8">

                {{-- FEATURED / HIGHLIGHT --}}
                @if($highlight)
                <div class="card mb-4">
                    @if($highlight->gambar)
                        <img class="card-img-top"
                             src="{{ Storage::url('doksli_gambar/' . $highlight->gambar) }}"
                             alt="{{ $highlight->judul }}">
                    @endif
                    <div class="card-body">
                        <div class="small text-muted">
                            {{ \Carbon\Carbon::parse($highlight->created_at)->format('d M Y') }}
                        </div>
                        <h2>{{ $highlight->judul }}</h2>
                        <p>{{ Str::limit(strip_tags($highlight->detail), 150) }}</p>
                    </div>
                </div>
                @endif

                {{-- LIST NEWS --}}
                <div class="row">
                    @foreach($news as $item)
                    <div class="col-lg-6">
                        <div class="card mb-4">
                            @if($item->gambar)
                                <img class="card-img-top"
                                     src="{{ Storage::url('doksli_gambar/' . $item->gambar) }}"
                                     alt="{{ $item->judul }}">
                            @endif
                            <div class="card-body">
                                <div class="small text-muted">
                                    {{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }}
                                </div>
                                <h2 class="h5">{{ $item->judul }}</h2>
                                <p>{{ Str::limit(strip_tags($item->detail), 100) }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

            </div>

            {{-- SIDEBAR KANAN --}}
            <div class="col-lg-4">

                {{-- SEARCH --}}
                <div class="card mb-4">
                    <div class="card-header">Search</div>
                    <div class="card-body">
                        <form action="{{ route('news.search') }}" method="GET">
                            <div class="input-group">
                                <input
                                    class="form-control"
                                    type="text"
                                    name="q"
                                    placeholder="Cari berita..."
                                    value="{{ request('q') }}"
                                >
                                <button class="btn btn-primary" type="submit">Go!</button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- CATEGORIES --}}
                <div class="card mb-4">
                    <div class="card-header">Categories</div>
                    <div class="card-body">
                        <ul class="list-unstyled mb-0">
                            @foreach($categories as $cat)
                            <li>
                                <a href="{{ route('news.category', $cat->id) }}">
                                    {{ $cat->name }}
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <footer class="py-5 bg-dark">
        <div class="container">
            <p class="m-0 text-center text-white">Copyright &copy; Your Website 2023</p>
        </div>
    </footer>

    @include('user.layout.script')
</body>
</html>