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
  $updateSQL = sprintf("UPDATE produk SET NamaProduk=%s, Harga=%s, Stok=%s WHERE ProdukID=%s",
                       GetSQLValueString($_POST['NamaProduk'], "text"),
                       GetSQLValueString($_POST['Harga'], "double"),
                       GetSQLValueString($_POST['Stok'], "int"),
                       GetSQLValueString($_POST['ProdukID'], "int"));

  mysql_select_db($database_koneksi, $koneksi);
  $Result1 = mysql_query($updateSQL, $koneksi) or die(mysql_error());

  $updateGoTo = "dataProduk.php?ProdukID=" . $row_produk[''] . "";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
}

$colname_produk = "-1";
if (isset($_GET['ProdukID'])) {
  $colname_produk = $_GET['ProdukID'];
}
mysql_select_db($database_koneksi, $koneksi);
$query_produk = sprintf("SELECT * FROM produk WHERE ProdukID LIKE %s", GetSQLValueString("%" . $colname_produk . "%", "text"));
$produk = mysql_query($query_produk, $koneksi) or die(mysql_error());
$row_produk = mysql_fetch_assoc($produk);
$totalRows_produk = mysql_num_rows($produk);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<table width="435" border="1" align="center">
  <tr style="background-color:#0cc">
    <td width="425" height="49" align="center"><b>UPDATE PRODUK</b></td>
  </tr>
  <tr>
    <td height="86" valign="top">&nbsp;
      <form action="<?php echo $editFormAction; ?>" method="post" name="form1" id="form1">
        <table align="center">
          <tr valign="baseline">
            <td nowrap="nowrap" align="right">Produk ID :</td>
            <td><?php echo $row_produk['ProdukID']; ?></td>
          </tr>
          <tr valign="baseline">
            <td nowrap="nowrap" align="right">Nama Produk :</td>
            <td><input type="text" name="NamaProduk" value="<?php echo htmlentities($row_produk['NamaProduk'], ENT_COMPAT, 'utf-8'); ?>" size="32" /></td>
          </tr>
          <tr valign="baseline">
            <td nowrap="nowrap" align="right">Harga :</td>
            <td><input type="text" name="Harga" value="<?php echo htmlentities($row_produk['Harga'], ENT_COMPAT, 'utf-8'); ?>" size="32" /></td>
          </tr>
          <tr valign="baseline">
            <td nowrap="nowrap" align="right">Stok :</td>
            <td><input type="text" name="Stok" value="<?php echo htmlentities($row_produk['Stok'], ENT_COMPAT, 'utf-8'); ?>" size="32" /></td>
          </tr>
          <tr valign="baseline">
            <td nowrap="nowrap" align="right">&nbsp;</td>
            <td><input type="submit" value="Update " /></td>
          </tr>
        </table>
        <input type="hidden" name="MM_update" value="form1" />
        <input type="hidden" name="ProdukID" value="<?php echo $row_produk['ProdukID']; ?>" />
      </form>
    <p>&nbsp;</p></td>
  </tr>
</table>
</body>
</html>
<?php
mysql_free_result($produk);
?>
