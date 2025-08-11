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
  $updateSQL = sprintf("UPDATE detailpenjualan SET PenjualanID=%s, ProdukID=%s, JumlahProduk=%s, SubTotal=%s WHERE DetailID=%s",
                       GetSQLValueString($_POST['PenjualanID'], "int"),
                       GetSQLValueString($_POST['ProdukID'], "int"),
                       GetSQLValueString($_POST['JumlahProduk'], "int"),
                       GetSQLValueString($_POST['SubTotal'], "double"),
                       GetSQLValueString($_POST['DetailID'], "int"));

  mysql_select_db($database_koneksi, $koneksi);
  $Result1 = mysql_query($updateSQL, $koneksi) or die(mysql_error());

  $updateGoTo = "dataDetailpenjualan.php?DetailID=" . $row_Detail[''] . "";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
}

$colname_Detail = "-1";
if (isset($_GET['DetailID'])) {
  $colname_Detail = $_GET['DetailID'];
}
mysql_select_db($database_koneksi, $koneksi);
$query_Detail = sprintf("SELECT * FROM detailpenjualan WHERE DetailID LIKE %s", GetSQLValueString("%" . $colname_Detail . "%", "text"));
$Detail = mysql_query($query_Detail, $koneksi) or die(mysql_error());
$row_Detail = mysql_fetch_assoc($Detail);
$totalRows_Detail = mysql_num_rows($Detail);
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
    <td width="482" height="59" align="center"><strong>UPDATE DETAIL PENJUALAN</strong></td>
  </tr>
  <tr>
    <td height="239" align="center" valign="top">&nbsp;
      <form action="<?php echo $editFormAction; ?>" method="post" name="form1" id="form1">
        <table align="center">
          <tr valign="baseline">
            <td nowrap="nowrap" align="right">Detail ID :</td>
            <td><?php echo $row_Detail['DetailID']; ?></td>
          </tr>
          <tr valign="baseline">
            <td nowrap="nowrap" align="right">Penjualan ID :</td>
            <td><input type="text" name="PenjualanID" value="<?php echo htmlentities($row_Detail['PenjualanID'], ENT_COMPAT, 'utf-8'); ?>" size="32" /></td>
          </tr>
          <tr valign="baseline">
            <td nowrap="nowrap" align="right">Produk ID :</td>
            <td><input type="text" name="ProdukID" value="<?php echo htmlentities($row_Detail['ProdukID'], ENT_COMPAT, 'utf-8'); ?>" size="32" /></td>
          </tr>
          <tr valign="baseline">
            <td nowrap="nowrap" align="right">Jumlah Produk :</td>
            <td><input type="text" name="JumlahProduk" value="<?php echo htmlentities($row_Detail['JumlahProduk'], ENT_COMPAT, 'utf-8'); ?>" size="32" /></td>
          </tr>
          <tr valign="baseline">
            <td nowrap="nowrap" align="right">Sub Total :</td>
            <td><input type="text" name="SubTotal" value="<?php echo htmlentities($row_Detail['SubTotal'], ENT_COMPAT, 'utf-8'); ?>" size="32" /></td>
          </tr>
          <tr valign="baseline">
            <td nowrap="nowrap" align="right">&nbsp;</td>
            <td><input type="submit" value="Update " /></td>
          </tr>
        </table>
        <input type="hidden" name="MM_update" value="form1" />
        <input type="hidden" name="DetailID" value="<?php echo $row_Detail['DetailID']; ?>" />
      </form>
    <p>&nbsp;</p></td>
  </tr>
</table>
</body>
</html>
<?php
mysql_free_result($Detail);
?>
