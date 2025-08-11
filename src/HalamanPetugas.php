<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
<style type="text/css">
body p {
	font-weight: bold;
}
</style>
<link href="SpryAssets/SpryMenuBarVertical.css" rel="stylesheet" type="text/css" />
<script src="SpryAssets/SpryMenuBar.js" type="text/javascript"></script>
</head>

<body>
<table width="599" border="1" align="center">
  <tr style="background-color:#0cc">
    <td height="66" colspan="2" align="center"><p>SELAMAT DATANG DI APLIKASI KASIR</p>
    <p>PETUGAS</p></td>
  </tr>
  <tr>
    <td width="414" height="91" valign="top"><ul id="MenuBar1" class="MenuBarVertical">
      <li><a class="MenuBarItemSubmenu" href="#">PENDATAAN</a>
        <ul>
          <li><a href="dataPelanggan.php">DATA PELANGGAN</a></li>
          <li><a href="dataPenjualan.php">DATA PENJUALAN</a></li>
          <li><a href="dataDetailpenjualan.php">DATA DETAIL PENJUALAN</a></li>
        </ul>
      </li>
      <li><a href="dataProduk.php" class="MenuBarItemSubmenu">STOCK BARANG</a>
        <ul>
          <li><a href="dataProduk.php">DAFTAR BARANG</a></li>
        </ul>
      </li>
      <li><a href="HalamanUtama.php">LOGOUT</a>        </li>
</ul></td>
    <td width="169" style="background-color:#0cc">&nbsp;</td>
  </tr>
  <tr>
    <td height="124" style="background-color:#0cc">&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
</table>
<script type="text/javascript">
var MenuBar1 = new Spry.Widget.MenuBar("MenuBar1", {imgRight:"SpryAssets/SpryMenuBarRightHover.gif"});
</script>
</body>
</html>