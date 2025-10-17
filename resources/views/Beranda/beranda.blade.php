@extends('layout.layout')

@section('content')
  <h1>INFORMATIKA</h1>
  <p>Selamat datang di situs Informatika. Ini adalah prototipe UTS yang menampilkan profil program studi, data mahasiswa, kurikulum, dan riset.</p>

  <h2>Highlight</h2>
  <ul>
    <li><strong>Akreditasi:</strong> Baik Sekali</li>
    <li><strong>Kurikulum:</strong> MBKM-ready, fokus AI & Web</li>
    <li><strong>Laboratorium:</strong> Jaringan, AI/ML, Rekayasa Perangkat Lunak</li>
  </ul>

  <h2>Agenda Terdekat</h2>
  <ol>
    <li>Seminar “AI untuk Industri” — 25 Okt</li>
    <li>Ujian Tengah Semester — 28–31 Okt</li>
  </ol>

  <p><a href="{{ route('profil') }}">Lihat Profil Program Studi →</a></p>
@endsection
  