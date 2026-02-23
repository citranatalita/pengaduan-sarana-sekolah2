@extends('layouts.app')
@section('content')

<h4>Detail Aspirasi</h4>

<div>
    <h5>{{ $aspirasi->judul }}</h5>
    <p><b>Status:</b> {{ $aspirasi->status }}</p>
    <p>{{ $aspirasi->deskripsi }}</p>
</div>

<hr>

<h5>Daftar Komentar</h5>

@foreach ($aspirasi->responses as $r)
    <div style="margin-bottom:10px;">
        <b>{{ $r->user->name }}</b><br>
        {{ $r->pesan }}
    </div>
@endforeach

<hr>

<h5>Tulis Komentar</h5>
<form action="/responses" method="POST">
    @csrf
    <input type="hidden" name="aspirasi_id" value="{{ $aspirasi->id }}">

    <textarea name="pesan" placeholder="Tulis komentar di sini..." class="form-control"></textarea>
    <br>

    <button type="submit" class="btn btn-primary">Kirim</button>
</form>

@endsection
