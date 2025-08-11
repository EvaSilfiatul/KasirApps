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

$maxRows_produk = 10;
$pageNum_produk = 0;
if (isset($_GET['pageNum_produk'])) {
  $pageNum_produk = $_GET['pageNum_produk'];
}
$startRow_produk = $pageNum_produk * $maxRows_produk;

mysql_select_db($database_koneksi, $koneksi);
$query_produk = "SELECT * FROM produk";
$query_limit_produk = sprintf("%s LIMIT %d, %d", $query_produk, $startRow_produk, $maxRows_produk);
$produk = mysql_query($query_limit_produk, $koneksi) or die(mysql_error());
$row_produk = mysql_fetch_assoc($produk);

if (isset($_GET['totalRows_produk'])) {
  $totalRows_produk = $_GET['totalRows_produk'];
} else {
  $all_produk = mysql_query($query_produk);
  $totalRows_produk = mysql_num_rows($all_produk);
}
$totalPages_produk = ceil($totalRows_produk/$maxRows_produk)-1;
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
    <td height="29">Produk ID</td>
    <td>Nama Produk</td>
    <td>Harga</td>
    <td>Stok</td>
    <td colspan="2">Action</td>
  </tr>
  <?php do { ?>
    <tr>
      <td height="26"><?php echo $row_produk['ProdukID']; ?></td>
      <td><?php echo $row_produk['NamaProduk']; ?></td>
      <td><?php echo $row_produk['Harga']; ?></td>
      <td><?php echo $row_produk['Stok']; ?></td>
      <td><a href="editProduk.php?ProdukID=<?php echo $row_produk['ProdukID']; ?>">Edit</a></td>
      <td><a href="deleteProduk.php?ProdukID=<?php echo $row_produk['ProdukID']; ?>">Delete</a></td>
    </tr>
    <?php } while ($row_produk = mysql_fetch_assoc($produk)); ?>
</table>
<p><a href="inputProduk.php">
<button style="background-color: #0cc; font-weight: bold;">LOGOUT</button></p>
</body>
</html>
<?php
mysql_free_result($produk);
?>
