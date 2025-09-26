<!DOCTYPE html>
<html>
<head>
    <title>Laporan Pembayaran SPP {{ $data_siswa->nama_siswa }}</title>
</head>
<body>
  <style>
    .page-break{
       page-break-after:always;
     }
    .text-center{
       text-align:center;
     }
    .text-header {
       font-size:1.1rem;
    }
    .size1 {
       font-size:24px;
       font-family: helvetica;
       font-style: bold;
    }
    .size2 {
       font-size:14pt;
       font-family: helvetica;
    }
    .border-bottom {
       border-bottom:1px black solid;
    }
    .border {
       border: 2px block solid;
    }
    .border-top {
       border-top:1px black solid;
    }
    .float-right {
       float:right;
    }
    .mt-4 {
       margin-top:4px;
     }
    .mx-1 {
       margin:1rem 0 1rem 0;
    }
    .mr-1 {
       margin-right:1rem;
    }
    .mt-1 {
       margin-top:1rem;
    }
    ml-2 {
       margin-left:2rem;
    }
    .ml-min-5 {
       margin-left:-5px;
    }
    .text-uppercase {
       font:uppercase;
    }
    .d1 {
       font-size:2rem;
    }
    .img {
       position:absolute;
    }
    .link {
       font-style:underline;
    }
    .text-desc {
       font-size:12px;
       font-family:helvetica;

    }
    .text-bold {
       font-style:bold;
    }
     table tr {
         text-align: center;
          padding-left: 20px;
     }
    .table-center {
       margin-left:auto;
       margin-right:auto;
    }
    .mb-1 {
       margin-bottom:1rem;
    }
    .ctr-histo {
      font-size:24px;
      font-family:helvetica;
      font-style:bold;
    }
    .footer1 {
      font-size:14px;
      font-family:helvetica;
      font-style:bold;
      float: right;
    }
    .dr_tgl {
      font-size:16px;
      font-family:helvetica;
      font-style:bold;
      text-align: center;
    }
    .alignMe b {
      float: left;
      font-size:14px;
      font-family:helvetica;
      display: inline-block;
      width: 15%;
      position: relative;
      padding-right: 10px;
    }
    .alignMe b::after {
    content: ":";
    position: absolute;
    right: 5px;
    }
 </style>
<br><br>
<center>
  <div class="text-center">
    <img src="{{ public_path('img/hol_logo.png') }}" class="img" alt="logo.png" width="90">
    <div style="margin-left:6rem;">
       <span class="size1" "text-header text-bold text-danger"> 
        LEMBAGA KURSUS DAN PELATIHAN (LKP) <br> HOUSE OF LEARNING <br>
             <span class="size2">Kursus Bahasa Inggris, Kursus Komputer dan Bimbingan Belajar</span> <br> 
       </span>
       <span class="text-desc">Jalan Melati 3, Pringombo, Pringsewu Timur, Kec. Pringsewu, Kab. Pringsewu - Lampung 35373<br>
        E-mail : houseoflearning76@gmail.com | Website : www.lpkhouseoflearning.com | NPSN : K5667625 <br> <br> <br></span>
        <span class="ctr-histo">LAPORAN PEMBAYARAN SPP</span> <br>
        <span class="ctr-histo">Tahun {{ request()->tahun_bayar }} </span> <br>
        {{-- <span class="dr_tgl">Dari tanggal {{ \Carbon\Carbon::parse(request()->tanggal_mulai)->format('d-m-Y') }} - {{ \Carbon\Carbon::parse(request()->tanggal_selesai)->format('d-m-Y') }}</b><br><br> --}}
    </div>
  </div> 
</center> <br>

<div class="alignMe">
  <b>Nama Siswa</b>{{ $data_siswa->nama_siswa }}<br>
  <b>NISN</b>{{ $data_siswa->nisn }}<br>
  <b>Kelas</b>{{ $data_siswa->kelas->nama_kelas }}<br>
  {{-- <b>Untuk Tahun</b>{{ request()->tahun_bayar }}<br><br> --}}
</div>   
<br>


<table style="" border="1" cellspacing="0" cellpadding="10" width="100%">
  <thead>
    <tr>
      <th style="font-family: sans-serif;">No</th>
      <th style="font-family: sans-serif;">Nama Siswa</th>
      <th style="font-family: sans-serif;">NISN</th>
      <th style="font-family: sans-serif;">Tanggal Bayar</th>
      <th style="font-family: sans-serif;">Nama Petugas</th>
      <th style="font-family: sans-serif;">Untuk Bulan</th>
      <th style="font-family: sans-serif;">Untuk Tahun</th>
      <th style="font-family: sans-serif;">Nominal</th>
    </tr>
  </thead>
  <tbody>
    @foreach($pembayaran as $row)
    <tr>
      <td style="font-family: sans-serif;">{{ $loop->iteration }}</td>
      <td style="font-family: sans-serif;">{{ $row->siswa->nama_siswa }}</td>
      <td style="font-family: sans-serif;">{{ $row->nisn }}</td>
      <td style="font-family: sans-serif;">{{ \Carbon\Carbon::parse($row->tanggal_bayar)->format('d-m-Y') }}</td>
      <td style="font-family: sans-serif;">{{ $row->petugas->nama_petugas }}</td>
      <td style="font-family: sans-serif;">{{ $row->bulan_bayar }}</td>
      <td style="font-family: sans-serif;">{{ $row->tahun_bayar }}</td>
      <td style="font-family: sans-serif;">{{ $row->jumlah_bayar }}</td>
    </tr>
    @endforeach
  </tbody>
</table> <br>
</div>
<footer>
  <span class="footer1">Pringsewu, {{ \Carbon\Carbon::parse($row->tanggal_bayar)->format('d-m-Y') }}  <br>
  Bagian Keuangan, <br> <br><br><br>
  {{ $row->petugas->nama_petugas }}
  </span>
</footer>
</div>
</body>
</html>