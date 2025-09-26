<!DOCTYPE html>
<html>
<head>
    <title>History Pembayaran SPP {{ $pembayaran->siswa->nama_siswa }}</title>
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
    .alignMe b {
      float: left;
      font-size:14px;
      font-family:helvetica;
      display: inline-block;
      width: 15%;
      position: relative;
      padding-right: 25px;
    }
    .alignMe b::after {
    content: ":";
    position: absolute;
    right: 10px;
    }
 </style>

<br><br>
<center>
  {{-- <h2 style="font-family: sans-serif;">History Pembayaran SPP --}}
    <div class="text-center">
      <img src="{{ public_path('img/hol_logo.png') }}" class="img" alt="logo.png" width="90">
      <div style="margin-left:6rem;">
         <span class="size1" "text-header text-bold text-danger"> 
          LEMBAGA KURSUS DAN PELATIHAN (LKP) <br> HOUSE OF LEARNING <br>
               <span class="size2">Kursus Bahasa Inggris, Kursus Komputer dan Bimbingan Belajar</span> <br> 
         </span>
         <span class="text-desc">Jalan Melati 3, Pringombo, Pringsewu Timur, Kec. Pringsewu, Kab. Pringsewu - Lampung 35373<br>
          E-mail : houseoflearning76@gmail.com | Website : www.lpkhouseoflearning.com | NPSN : K5667625 <br> <br> <br></span>
          <span class="ctr-histo">KUITANSI PEMBAYARAN SPP</span>
      </div>    
      </div>
   {{-- </h2> --}}
</center>
<br>
<div class="alignMe">
  <b>Nama Siswa </b>{{ $pembayaran->siswa->nama_siswa }}<br>
  <b>Kelas </b>{{ $pembayaran->siswa->kelas->nama_kelas }}<br>
  <b>NISN </b>{{ $pembayaran->siswa->nisn }}<br>
  <b>NIS </b>{{ $pembayaran->siswa->nis }}<br>
</div>

<br>
<table style="" border="1" cellspacing="0" cellpadding="10" width="100%">
  <thead>
    <tr>
      <th scope="col" style="font-family: sans-serif;">Petugas</th>
      <th scope="col" style="font-family: sans-serif;">Untuk Tahun</th>
      <th scope="col" style="font-family: sans-serif;">Untuk Bulan</th>
      <th scope="col" style="font-family: sans-serif;">Jumlah Bayar</th>
      <th scope="col" style="font-family: sans-serif;">Kode Pembayaran</th>
      <th scope="col" style="font-family: sans-serif;">Tanggal Bayar</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td style="font-family: sans-serif;">{{ $pembayaran->petugas->nama_petugas }}</td>
      <td style="font-family: sans-serif;">{{ $pembayaran->tahun_bayar }}</td>
      <td style="font-family: sans-serif;">{{ $pembayaran->bulan_bayar }}</td>
      <td style="font-family: sans-serif;">{{ $pembayaran->jumlah_bayar }}</td>
      <td style="font-family: sans-serif;">{{ $pembayaran->kode_pembayaran }}</td>
      <td style="font-family: sans-serif;">{{ \Carbon\Carbon::parse($pembayaran->tanggal_bayar)->format('d-m-Y') }}</td>
    </tr>
  </tbody>
</table> <br>
  </div>
  <footer>
    <span class="footer1">Pringsewu, {{ \Carbon\Carbon::parse($pembayaran->tanggal_bayar)->format('d-m-Y') }}  <br>
    Bagian Keuangan, <br> <br><br><br>
    {{ $pembayaran->petugas->nama_petugas }}
    </span>
  </footer>
</div>
</body>
</html>