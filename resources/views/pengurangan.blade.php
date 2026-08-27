@extends('greeting')
@section('content')

<form action="{{route('action-pengurangan')}}" method="POST">
    @csrf
    {{-- 419: page expired --}}
    <div class="mb-3">
        <label for="">Angka 1</label>
        <input type="number" name="angka1" placeholder="Masukkan angka">
    </div>
    <div class="mb-3">
        <label for="">Angka 2</label>
        <input type="number" name="angka2" placeholder="Masukkan angka">
    </div>
    <button type="submit">Prosess</button>
</form>

<h3>Hasil Pengurangan: {{$kurang}}</h3>
@endsection
