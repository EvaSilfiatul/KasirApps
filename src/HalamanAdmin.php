<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
<script src="SpryAssets/SpryMenuBar.js" type="text/javascript"></script>
<link href="SpryAssets/SpryMenuBarVertical.css" rel="stylesheet" type="text/css" />
</head>

<body>
<table width="592" border="1" align="center">
  <tr style="background-color:#0cc">
    <td height="70" colspan="2" align="center"><p><strong>SELAMAT DATANG DI APLIKASI KASIR</strong></p>
    <p><strong>ADMIN</strong></p></td>
  </tr>
  <tr>
    <td width="130" height="109" style="background-color:#0cc"><ul id="MenuBar1" class="MenuBarVertical">
      <li><a class="MenuBarItemSubmenu" href="#">REGISTRASI</a>
        <ul>
          <li><a href="inputPelanggan.php">PELANGGAN</a></li>
          <li><a href="inputProduk.php">PRODUK</a></li>
          <li><a href="inputDetailpenjualan.php">DETAIL PENJUALAN</a></li>
          <li><a href="inputPenjualan.php">PENJUALAN</a></li>
          <li><a href="loginAdmin.php">ADMIN</a></li>
          <li><a href="LoginPetugas.php">PETUGAS</a></li>
        </ul>
      </li>
      <li><a href="dataPelanggan.php" class="MenuBarItemSubmenu">PENDATAAN</a>
        <ul>
          <li><a href="dataPelanggan.php">DATA PELANGGAN</a></li>
          <li><a href="dataPenjualan.php">DATA PENJUALAN</a></li>
          <li><a href="dataDetailpenjualan.php">DATA DETAIL PENJUALAN</a></li>
          <li><a href="dataProduk.php">DATA PRODUK</a></li>
        </ul>
      </li>
      <li><a class="MenuBarItemSubmenu" href="LapPelanggan.php">LAPORAN</a>
        <ul>
          <li><a href="LapPelanggan.php">LAPORAN PELANGGAN</a>            </li>
          <li><a href="LapPenjualan.php">LAPORAN PENJUALAN</a></li>
          <li><a href="LapDetail.php">LAPORAN DETAIL PENJUALAN</a></li>
          <li><a href="LapProduk.php">LAPORAN PRODUK</a></li>
        </ul>
      </li>
      <li><a href="HalamanUtama.php">LOGOUT</a></li>
    </ul></td>
    <td width="446">&nbsp;</td>
  </tr>
  <tr>
    <td height="111">&nbsp;</td>
    <td style="background-color:#0cc">&nbsp;</td>
  </tr>
</table>
<script type="text/javascript">
var MenuBar1 = new Spry.Widget.MenuBar("MenuBar1", {imgRight:"SpryAssets/SpryMenuBarRightHover.gif"});
</script>
</body>
</html>