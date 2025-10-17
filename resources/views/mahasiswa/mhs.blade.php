@extends('layout.layout')

@section('content')
  <h1>Mahasiswa</h1>
  <p>Data singkat mahasiswa aktif & aktivitas kemahasiswaan.</p>

  <table border="1" cellpadding="6">
    <tr><th>NIM</th><th>Nama</th><th>Kelas</th><th>Minat</th></tr>
    <tr><td>2401001</td><td>Justin Christian Adam</td><td>IF-2024</td><td>Web & UI/UX</td></tr>
    <tr><td>2401002</td><td>Richard</td><td>IF-2024</td><td>Backend</td></tr>
    <tr><td>2401003</td><td>Christabella</td><td>IF-2024</td><td>Data</td></tr>
  </table>

  <h2>Organisasi & Prestasi</h2>
  <ul>
    <li>HIMTI — Divisi Riset.</li>
    <li>Finalis UI/UX National Challenge 2025.</li>
  </ul>
@endsection
