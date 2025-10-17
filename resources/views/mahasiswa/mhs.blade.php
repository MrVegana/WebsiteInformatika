@extends('layout.layout')

@section('content')
  <h1>Data Mahasiswa</h1>
  <p>Contoh daftar mahasiswa aktif (dummy data untuk UTS).</p>

  <table border="1" cellpadding="6">
    <tr><th>NIM</th><th>Nama</th><th>Kelas</th><th>Minat</th></tr>
    <tr><td>2401001</td><td>Justin Christian Adam</td><td>IF-2024</td><td>Web & UI/UX</td></tr>
    <tr><td>2401002</td><td>Richard</td><td>IF-2024</td><td>Backend</td></tr>
    <tr><td>2401003</td><td>Christabella</td><td>IF-2024</td><td>Data</td></tr>
  </table>

  <h2>Prestasi</h2>
  <ul>
    <li>Juara 2 Hackathon Kampus 2025</li>
    <li>Finalis UI/UX National Challenge</li>
  </ul>
@endsection
