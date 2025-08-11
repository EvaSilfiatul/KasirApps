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

$maxRows_Lpenjualan = 10;
$pageNum_Lpenjualan = 0;
if (isset($_GET['pageNum_Lpenjualan'])) {
  $pageNum_Lpenjualan = $_GET['pageNum_Lpenjualan'];
}
$startRow_Lpenjualan = $pageNum_Lpenjualan * $maxRows_Lpenjualan;

mysql_select_db($database_koneksi, $koneksi);
$query_Lpenjualan = "SELECT * FROM penjualan";
$query_limit_Lpenjualan = sprintf("%s LIMIT %d, %d", $query_Lpenjualan, $startRow_Lpenjualan, $maxRows_Lpenjualan);
$Lpenjualan = mysql_query($query_limit_Lpenjualan, $koneksi) or die(mysql_error());
$row_Lpenjualan = mysql_fetch_assoc($Lpenjualan);

if (isset($_GET['totalRows_Lpenjualan'])) {
  $totalRows_Lpenjualan = $_GET['totalRows_Lpenjualan'];
} else {
  $all_Lpenjualan = mysql_query($query_Lpenjualan);
  $totalRows_Lpenjualan = mysql_num_rows($all_Lpenjualan);
}
$totalPages_Lpenjualan = ceil($totalRows_Lpenjualan/$maxRows_Lpenjualan)-1;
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
<table width="693" border="1" align="center">
  <tr style="background-color:#0cc">
    <td width="683" height="131" align="center" valign="top"><p>LAPORAN DATA PENJUALAN&nbsp;
      </p>
      <p>PT CAHAYA ABADI</p>
      <table width="696" border="1" cellpadding="1" cellspacing="1">
        <tr style="background-color:#0c9">
          <td width="159">Penjualan ID</td>
          <td width="190">Tanggal Penjualan</td>
          <td width="153">Total Harga</td>
          <td width="181">Pelanggan ID</td>
        </tr>
        <?php do { ?>
          <tr style="background-color:#FFF">
            <td><?php echo $row_Lpenjualan['PenjualanID']; ?></td>
            <td><?php echo $row_Lpenjualan['TanggalPenjualan']; ?></td>
            <td><?php echo $row_Lpenjualan['TotalHarga']; ?></td>
            <td><?php echo $row_Lpenjualan['PelangganID']; ?></td>
          </tr>
          <?php } while ($row_Lpenjualan = mysql_fetch_assoc($Lpenjualan)); ?>
    </table></td>
  </tr>
  <tr style="background-color:#0cc">
    <td height="47" align="center"><b>TAHUN 2024</b></td>
  </tr>
</table>
<p align="center"><a href="HalamanAdmin.php">
<button style="background-color: #0cc; font-weight: bold;">LOGOUT</button></a>  <button autofocus="autofocus" onclick="window.print();" style="background-color: #0cc; font-weight: bold;">CETAK</button></p>
</body>
</html>
<?php
mysql_free_result($Lpenjualan);
?>
