@extends('errors.layout', [
    'code' => '419',
    'title' => 'Sesi pendakianmu sudah kedaluwarsa',
    'message' => 'Halaman terlalu lama dibiarkan terbuka sehingga tanda pengamannya habis. Muat ulang halaman, lalu coba lagi.',
    'needle' => 'steady',
])
@section('actions')
    <a class="btn btn--ghost" href="javascript:location.reload()">Muat Ulang</a>
@endsection
