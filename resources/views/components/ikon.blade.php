{{-- Ikon rata. Senarai nama: config/ikon.php --}}
@props(['nama'])
@php([$lebar, $tinggi, $laluan] = config("ikon.{$nama}"))
<svg {{ $attributes->merge(['class' => 'ikon']) }} viewBox="0 0 {{ $lebar }} {{ $tinggi }}" fill="currentColor" aria-hidden="true"><path d="{{ $laluan }}" /></svg>
