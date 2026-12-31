{{-- Jubin ikon 3D berkilat. Sama rupa dengan Components/IkonHias.vue di dashboard. --}}
@props(['nama', 'tema' => 'ungu'])
<span {{ $attributes->merge(['class' => "ikon-hias tema-{$tema}"]) }} aria-hidden="true"><x-ikon :nama="$nama" /></span>
