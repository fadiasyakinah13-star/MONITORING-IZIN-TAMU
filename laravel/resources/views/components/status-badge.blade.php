@props(['status'])
@php
$map=['menunggu_izin'=>['warning','Menunggu Izin'],'disetujui'=>['primary','Disetujui'],'ditolak'=>['danger','Ditolak'],'aktif'=>['success','Aktif'],'selesai'=>['secondary','Selesai'],'kedaluwarsa'=>['dark','Kedaluwarsa']];
$item=$map[$status] ?? ['secondary',$status];
@endphp
<span class="badge text-bg-{{ $item[0] }}">{{ $item[1] }}</span>
