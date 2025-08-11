<?php require_once('Connections/koneksi.php'); ?>
<?php
if (!function_exists("GetSQLValueString")) {
function GetSQLValueString($theValue, $theType, $theDefinedValue = "", $theNotDefinedValue = "") 
{
  if (PHP_VERSION < 6) {
    $theValue = get_magic_quotes_gpc() ? stripslashes($theValue) : $theValue;
  }

  $theValue = function_exists("mysql_real_escape_string") ? mysql_real_escape_string($theValue) : mysql_escape_string($theValue);

  switch ($theType) {
    case "text":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;    
    case "long":
    case "int":
      $theValue = ($theValue != "") ? intval($theValue) : "NULL";
      break;
    case "double":
      $theValue = ($theValue != "") ? doubleval($theValue) : "NULL";
      break;
    case "date":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;
    case "defined":
      $theValue = ($theValue != "") ? $theDefinedValue : $theNotDefinedValue;
      break;
  }
  return $theValue;
}
}

$maxRows_Lproduk = 10;
$pageNum_Lproduk = 0;
if (isset($_GET['pageNum_Lproduk'])) {
  $pageNum_Lproduk = $_GET['pageNum_Lproduk'];
}
$startRow_Lproduk = $pageNum_Lproduk * $maxRows_Lproduk;

mysql_select_db($database_koneksi, $koneksi);
$query_Lproduk = "SELECT * FROM produk";
$query_limit_Lproduk = sprintf("%s LIMIT %d, %d", $query_Lproduk, $startRow_Lproduk, $maxRows_Lproduk);
$Lproduk = mysql_query($query_limit_Lproduk, $koneksi) or die(mysql_error());
$row_Lproduk = mysql_fetch_assoc($Lproduk);

if (isset($_GET['totalRows_Lproduk'])) {
  $totalRows_Lproduk = $_GET['totalRows_Lproduk'];
} else {
  $all_Lproduk = mysql_query($query_Lproduk);
  $totalRows_Lproduk = mysql_num_rows($all_Lproduk);
}
$totalPages_Lproduk = ceil($totalRows_Lproduk/$maxRows_Lproduk)-1;
?>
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
</head>

<body>
<table width="564" border="1" align="center">
  <tr style="background-color:#0cc">
    <td width="554" height="50" align="center" valign="bottom"><p>LAPORAN DATA PRODUK</p>
      <p>PT CAHAYA ABADI&nbsp;
      </p>
      <table width="558" border="1" cellpadding="1" cellspacing="1">
        <tr style="background-color:#0c9">
          <td width="133">ProdukID</td>
          <td width="154">NamaProduk</td>
          <td width="109">Harga</td>
          <td width="139">Stok</td>
        </tr>
        <?php do { ?>
          <tr style="background-color:#FFF">
            <td><?php echo $row_Lproduk['ProdukID']; ?></td>
            <td><?php echo $row_Lproduk['NamaProduk']; ?></td>
            <td><?php echo $row_Lproduk['Harga']; ?></td>
            <td><?php echo $row_Lproduk['Stok']; ?></td>
          </tr>
          <?php } while ($row_Lproduk = mysql_fetch_assoc($Lproduk)); ?>
    </table></td>
  </tr>
  <tr>
    <td height="51" align="center" style="background-color:#0cc"><b>TAHUN 2024</b></td>
  </tr>
</table>
<p align="center"><a href="HalamanAdmin.php"><button style="background-color: #0cc; font-weight: bold;">LOGOUT</button></a> 
   <button autofocus="autofocus" onclick="window.print();" style="background-color: #0cc; font-weight: bold;">CETAK</button></p>
</body>
</html>
<?php
mysql_free_result($Lproduk);
?>
