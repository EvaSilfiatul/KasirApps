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

$maxRows_penjualan = 10;
$pageNum_penjualan = 0;
if (isset($_GET['pageNum_penjualan'])) {
  $pageNum_penjualan = $_GET['pageNum_penjualan'];
}
$startRow_penjualan = $pageNum_penjualan * $maxRows_penjualan;

mysql_select_db($database_koneksi, $koneksi);
$query_penjualan = "SELECT * FROM penjualan";
$query_limit_penjualan = sprintf("%s LIMIT %d, %d", $query_penjualan, $startRow_penjualan, $maxRows_penjualan);
$penjualan = mysql_query($query_limit_penjualan, $koneksi) or die(mysql_error());
$row_penjualan = mysql_fetch_assoc($penjualan);

if (isset($_GET['totalRows_penjualan'])) {
  $totalRows_penjualan = $_GET['totalRows_penjualan'];
} else {
  $all_penjualan = mysql_query($query_penjualan);
  $totalRows_penjualan = mysql_num_rows($all_penjualan);
}
$totalPages_penjualan = ceil($totalRows_penjualan/$maxRows_penjualan)-1;
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<table border="1" cellpadding="1" cellspacing="1">
  <tr style="background-color:#0cc">
    <td width="150">Penjualan ID</td>
    <td width="181">Tanggal Penjualan</td>
    <td width="144">Total Harga</td>
    <td width="153">Pelanggan ID</td>
    <td colspan="2">Action</td>
  </tr>
  <?php do { ?>
    <tr>
      <td height="31"><?php echo $row_penjualan['PenjualanID']; ?></td>
      <td><?php echo $row_penjualan['TanggalPenjualan']; ?></td>
      <td><?php echo $row_penjualan['TotalHarga']; ?></td>
      <td><?php echo $row_penjualan['PelangganID']; ?></td>
      <td width="29"><a href="editPenjualan.php?PenjualanID=<?php echo $row_penjualan['PenjualanID']; ?>"> Edit</a></td>
      <td width="45"><a href="deletePenjualan.php?PenjualanID=<?php echo $row_penjualan['PenjualanID']; ?>">Delete</a></td>
    </tr>
    <?php } while ($row_penjualan = mysql_fetch_assoc($penjualan)); ?>
</table>
<p><a href="inputPenjualan.php">
<button style="background-color: #0cc; font-weight: bold;">LOGOUT</button></a></p>
<p>&nbsp;</p>
</body>
</html>
<?php
mysql_free_result($penjualan);
?>
