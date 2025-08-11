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

$maxRows_pelanggan = 10;
$pageNum_pelanggan = 0;
if (isset($_GET['pageNum_pelanggan'])) {
  $pageNum_pelanggan = $_GET['pageNum_pelanggan'];
}
$startRow_pelanggan = $pageNum_pelanggan * $maxRows_pelanggan;

mysql_select_db($database_koneksi, $koneksi);
$query_pelanggan = "SELECT * FROM pelanggan";
$query_limit_pelanggan = sprintf("%s LIMIT %d, %d", $query_pelanggan, $startRow_pelanggan, $maxRows_pelanggan);
$pelanggan = mysql_query($query_limit_pelanggan, $koneksi) or die(mysql_error());
$row_pelanggan = mysql_fetch_assoc($pelanggan);

if (isset($_GET['totalRows_pelanggan'])) {
  $totalRows_pelanggan = $_GET['totalRows_pelanggan'];
} else {
  $all_pelanggan = mysql_query($query_pelanggan);
  $totalRows_pelanggan = mysql_num_rows($all_pelanggan);
}
$totalPages_pelanggan = ceil($totalRows_pelanggan/$maxRows_pelanggan)-1;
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
    <td width="156" height="27">Pelanggan ID</td>
    <td width="177">Nama Pelanggan</td>
    <td width="122">Alamat</td>
    <td width="186">Nomor Telephone</td>
    <td colspan="2">Action</td>
  </tr>
  <?php do { ?>
    <tr>
      <td height="28"><?php echo $row_pelanggan['PelangganID']; ?></td>
      <td><?php echo $row_pelanggan['NamaPelanggan']; ?></td>
      <td><?php echo $row_pelanggan['Alamat']; ?></td>
      <td><?php echo $row_pelanggan['NomorTelephone']; ?></td>
      <td width="26"><a href="EditPelanggan.php?PelangganID=<?php echo $row_pelanggan['PelangganID']; ?>">Edit</a></td>
      <td width="43"><a href="deletePelanggan.php?PelangganID=<?php echo $row_pelanggan['PelangganID']; ?>">Delete</a></td>
    </tr>
    <?php } while ($row_pelanggan = mysql_fetch_assoc($pelanggan)); ?>
</table>
<p><a href="inputPelanggan.php"><button style="background-color: #0cc; font-weight: bold;">LOGOUT</button></a></p>
</body>
</html>
<?php
mysql_free_result($pelanggan);
?>
