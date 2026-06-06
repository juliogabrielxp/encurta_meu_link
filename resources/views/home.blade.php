@extends('app')

@section('content')
<div class="container py-5" style="max-width: 700px">
  <h4 class="mb-4">Encurtador de URL</h4>

  @if(session('short'))
    <div class="alert alert-success d-flex justify-content-between align-items-center">
      <a href="{{ session('short') }}">{{ session('short') }}</a>
      <button class="btn btn-sm btn-outline-success"
        onclick="navigator.clipboard.writeText('{{ session('short') }}')">Copiar</button>
    </div>
  @endif

  <form action="/shorten" method="POST" class="mb-4">
    @csrf
    <div class="input-group">
      <input type="url" name="original_url" class="form-control"
        placeholder="https://exemplo.com/url-longa" required>
      <button class="btn btn-primary">Encurtar</button>
    </div>
    @error('original_url')
      <div class="text-danger small mt-1">{{ $message }}</div>
    @enderror
  </form>

  <table class="table table-sm">
    <thead><tr><th>Link curto</th><th>Destino</th><th>Cliques</th></tr></thead>
    <tbody>
      @foreach($urls as $url)
        <tr>
          <td><a target="_blank" href="/{{ $url->code }}">{{ url($url->code) }}</a></td>
          <td class="text-truncate" style="max-width:260px">{{ $url->original_url }} </td>
          <td><span class="badge bg-primary">{{ $url->clicks }} </span></td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection
