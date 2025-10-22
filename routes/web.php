<?php

use Illuminate\Support\Facades\Route;

Route::redirect('/', '/beranda'); // redirect root ke beranda

Route::get('/beranda', fn () => view('Beranda.beranda'))->name('beranda');
Route::get('/profil', fn () => view('profil.profil'))->name('profil');
Route::get('/mahasiswa', fn () => view('mahasiswa.mhs'))->name('mahasiswa');
Route::get('/pendidikan', fn () => view('pendidikan.pendidikan'))->name('pendidikan');
Route::get('/riset', fn () => view('riset.riset'))->name('riset');
Route::get('/lain-lainnya', fn () => view('lain_lainnya.lain'))->name('lainnya');

// Tambahkan redirect agar /Beranda (B besar) tetap jalan
Route::get('/Beranda', fn () => redirect()->route('beranda'));

// admiin
Route::get('/admin', fn () => view('admin.mahasiswa.index'))->name('admin');