@extends('app')
@section('content')

<div class="container py-4 py-md-5 px-3" style="max-width: 700px">

  <h4 class="mb-4 fw-semibold">🔗 Encurtador de URL</h4>

  @if(session('short'))
    <div class="alert alert-success d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2 mb-4">
      <a href="{{ session('short') }}" class="text-break">{{ session('short') }}</a>
      <button class="btn btn-sm btn-outline-success flex-shrink-0"
        onclick="navigator.clipboard.writeText('{{ session('short') }}')">
        Copiar
      </button>
    </div>
  @endif

  <form action="/shorten" method="POST" class="mb-4">
    @csrf
    <div class="d-flex flex-column flex-sm-row gap-2">
      <input type="url" name="original_url" class="form-control"
        placeholder="https://exemplo.com/url-longa" required>
      <button class="btn btn-primary flex-shrink-0">Encurtar</button>
    </div>
    @error('original_url')
      <div class="text-danger small mt-1">{{ $message }}</div>
    @enderror
  </form>

  {{-- Tabela desktop --}}
  <div class="d-none d-md-block">
    <table class="table table-sm table-hover align-middle">
      <thead class="table-light">
        <tr>
          <th>Link curto</th>
          <th>Destino</th>
          <th>Cliques</th>
        </tr>
      </thead>
      <tbody>
        @foreach($urls as $url)
          <tr>
            <td>
              <a target="_blank" href="/{{ $url->code }}">{{ url($url->code) }}</a>
            </td>
            <td class="text-truncate" style="max-width: 260px">
              {{ $url->original_url }}
            </td>
            <td>
              <span class="badge bg-primary">{{ $url->clicks }}</span>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  {{-- Cards mobile --}}
  <div class="d-md-none d-flex flex-column gap-3">
    @foreach($urls as $url)
      <div class="card shadow-sm border-0">
        <div class="card-body py-3">
          <div class="d-flex justify-content-between align-items-center mb-1">
            <a target="_blank" href="/{{ $url->code }}" class="fw-semibold text-primary text-break">
              {{ url($url->code) }}
            </a>
            <span class="badge bg-primary ms-2 flex-shrink-0">{{ $url->clicks }} cliques</span>
          </div>
          <p class="text-muted small mb-0 text-truncate">{{ $url->original_url }}</p>
        </div>
      </div>
    @endforeach
  </div>

</div>

@endsection
