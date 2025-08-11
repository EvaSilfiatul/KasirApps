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

$editFormAction = $_SERVER['PHP_SELF'];
if (isset($_SERVER['QUERY_STRING'])) {
  $editFormAction .= "?" . htmlentities($_SERVER['QUERY_STRING']);
}

if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "form1")) {
  $updateSQL = sprintf("UPDATE penjualan SET TanggalPenjualan=%s, TotalHarga=%s, PelangganID=%s WHERE PenjualanID=%s",
                       GetSQLValueString($_POST['TanggalPenjualan'], "date"),
                       GetSQLValueString($_POST['TotalHarga'], "double"),
                       GetSQLValueString($_POST['PelangganID'], "int"),
                       GetSQLValueString($_POST['PenjualanID'], "int"));

  mysql_select_db($database_koneksi, $koneksi);
  $Result1 = mysql_query($updateSQL, $koneksi) or die(mysql_error());

  $updateGoTo = "dataPenjualan.php?PenjualanID=" . $row_penjualan['PenjualanID'] . "";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
}

$colname_penjualan = "-1";
if (isset($_GET['PenjualanID'])) {
  $colname_penjualan = $_GET['PenjualanID'];
}
mysql_select_db($database_koneksi, $koneksi);
$query_penjualan = sprintf("SELECT * FROM penjualan WHERE PenjualanID LIKE %s", GetSQLValueString("%" . $colname_penjualan . "%", "text"));
$penjualan = mysql_query($query_penjualan, $koneksi) or die(mysql_error());
$row_penjualan = mysql_fetch_assoc($penjualan);
$totalRows_penjualan = mysql_num_rows($penjualan);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<table width="488" border="1" align="center">
  <tr style="background-color:#0cc">
    <td width="482" height="56" align="center"><b>UPDATE PENJUALAN</b></td>
  </tr>
  <tr>
    <td height="136" valign="top">&nbsp;
      <form action="<?php echo $editFormAction; ?>" method="post" name="form1" id="form1">
        <table align="center">
          <tr valign="baseline">
            <td nowrap="nowrap" align="right">Penjualan ID :</td>
            <td><?php echo $row_penjualan['PenjualanID']; ?></td>
          </tr>
          <tr valign="baseline">
            <td nowrap="nowrap" align="right">Tanggal Penjualan :</td>
            <td><input type="text" name="TanggalPenjualan" value="<?php echo htmlentities($row_penjualan['TanggalPenjualan'], ENT_COMPAT, 'utf-8'); ?>" size="32" /></td>
          </tr>
          <tr valign="baseline">
            <td nowrap="nowrap" align="right">Total Harga :</td>
            <td><input type="text" name="TotalHarga" value="<?php echo htmlentities($row_penjualan['TotalHarga'], ENT_COMPAT, 'utf-8'); ?>" size="32" /></td>
          </tr>
          <tr valign="baseline">
            <td nowrap="nowrap" align="right">Pelanggan ID :</td>
            <td><input type="text" name="PelangganID" value="<?php echo htmlentities($row_penjualan['PelangganID'], ENT_COMPAT, 'utf-8'); ?>" size="32" /></td>
          </tr>
          <tr valign="baseline">
            <td nowrap="nowrap" align="right">&nbsp;</td>
            <td><input type="submit" value="Update" /></td>
          </tr>
        </table>
        <input type="hidden" name="MM_update" value="form1" />
        <input type="hidden" name="PenjualanID" value="<?php echo $row_penjualan['PenjualanID']; ?>" />
      </form>
    <p>&nbsp;</p></td>
  </tr>
</table>
</body>
</html>
<?php
mysql_free_result($penjualan);
?>
