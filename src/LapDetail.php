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

$maxRows_Ldetail = 10;
$pageNum_Ldetail = 0;
if (isset($_GET['pageNum_Ldetail'])) {
  $pageNum_Ldetail = $_GET['pageNum_Ldetail'];
}
$startRow_Ldetail = $pageNum_Ldetail * $maxRows_Ldetail;

mysql_select_db($database_koneksi, $koneksi);
$query_Ldetail = "SELECT * FROM detailpenjualan";
$query_limit_Ldetail = sprintf("%s LIMIT %d, %d", $query_Ldetail, $startRow_Ldetail, $maxRows_Ldetail);
$Ldetail = mysql_query($query_limit_Ldetail, $koneksi) or die(mysql_error());
$row_Ldetail = mysql_fetch_assoc($Ldetail);

if (isset($_GET['totalRows_Ldetail'])) {
  $totalRows_Ldetail = $_GET['totalRows_Ldetail'];
} else {
  $all_Ldetail = mysql_query($query_Ldetail);
  $totalRows_Ldetail = mysql_num_rows($all_Ldetail);
}
$totalPages_Ldetail = ceil($totalRows_Ldetail/$maxRows_Ldetail)-1;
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
<table width="689" border="1" align="center">
  <tr style="background-color:#0cc">
    <td width="679" height="131" align="center" valign="bottom"><p>LAPORAN DATA DETAIL PENJUALAN</p>
      <p>PT CAHAYA ABADI&nbsp;
      </p>
      <table width="683" border="1" cellpadding="1" cellspacing="1">
        <tr style="background-color:#0c9">
          <td width="111">Detail ID</td>
          <td width="134">Penjualan ID</td>
          <td width="121">Produk ID</td>
          <td width="146">Jumlah Produk</td>
          <td width="132">Sub Total</td>
        </tr>
        <?php do { ?>
          <tr style="background-color:#FFF">
            <td height="26"><?php echo $row_Ldetail['DetailID']; ?></td>
            <td><?php echo $row_Ldetail['PenjualanID']; ?></td>
            <td><?php echo $row_Ldetail['ProdukID']; ?></td>
            <td><?php echo $row_Ldetail['JumlahProduk']; ?></td>
            <td><?php echo $row_Ldetail['SubTotal']; ?></td>
          </tr>
          <?php } while ($row_Ldetail = mysql_fetch_assoc($Ldetail)); ?>
    </table></td>
  </tr>
  <tr style="background-color:#0cc">
    <td height="50" align="center"><strong>TAHUN 2024</strong></td>
  </tr>
</table>
<p align="center"><a href="HalamanAdmin.php">
<button style="background-color: #0cc; font-weight: bold;">LOGOUT</button></a>  <button autofocus="autofocus" onclick="window.print();" style="background-color: #0cc; font-weight: bold;">CETAK</button></p>
</body>
</html>
<?php
mysql_free_result($Ldetail);
?>
