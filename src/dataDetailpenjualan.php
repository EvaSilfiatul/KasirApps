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

$maxRows_detailP = 10;
$pageNum_detailP = 0;
if (isset($_GET['pageNum_detailP'])) {
  $pageNum_detailP = $_GET['pageNum_detailP'];
}
$startRow_detailP = $pageNum_detailP * $maxRows_detailP;

mysql_select_db($database_koneksi, $koneksi);
$query_detailP = "SELECT * FROM detailpenjualan";
$query_limit_detailP = sprintf("%s LIMIT %d, %d", $query_detailP, $startRow_detailP, $maxRows_detailP);
$detailP = mysql_query($query_limit_detailP, $koneksi) or die(mysql_error());
$row_detailP = mysql_fetch_assoc($detailP);

if (isset($_GET['totalRows_detailP'])) {
  $totalRows_detailP = $_GET['totalRows_detailP'];
} else {
  $all_detailP = mysql_query($query_detailP);
  $totalRows_detailP = mysql_num_rows($all_detailP);
}
$totalPages_detailP = ceil($totalRows_detailP/$maxRows_detailP)-1;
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
    <td>Detail ID</td>
    <td>Penjualan ID</td>
    <td>Produk ID</td>
    <td>Jumlah Produk</td>
    <td>Sub Total</td>
    <td colspan="2">Action</td>
  </tr>
  <?php do { ?>
    <tr>
      <td><?php echo $row_detailP['DetailID']; ?></td>
      <td><?php echo $row_detailP['PenjualanID']; ?></td>
      <td><?php echo $row_detailP['ProdukID']; ?></td>
      <td><?php echo $row_detailP['JumlahProduk']; ?></td>
      <td><?php echo $row_detailP['SubTotal']; ?></td>
      <td><a href="editDetail.php?DetailID=<?php echo $row_detailP['DetailID']; ?>">Edit</a></td>
      <td><a href="deleteDetail.php?DetailID=<?php echo $row_detailP['DetailID']; ?>">Delete</a></td>
    </tr>
    <?php } while ($row_detailP = mysql_fetch_assoc($detailP)); ?>
</table>
<p><a href="inputDetailpenjualan.php"><button style="background-color: #0cc; font-weight: bold;">LOGOUT</button></a></p>
</body>
</html>
<?php
mysql_free_result($detailP);
?>
