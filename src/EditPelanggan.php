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
  $updateSQL = sprintf("UPDATE pelanggan SET NamaPelanggan=%s, Alamat=%s, NomorTelephone=%s WHERE PelangganID=%s",
                       GetSQLValueString($_POST['NamaPelanggan'], "text"),
                       GetSQLValueString($_POST['Alamat'], "text"),
                       GetSQLValueString($_POST['NomorTelephone'], "text"),
                       GetSQLValueString($_POST['PelangganID'], "int"));

  mysql_select_db($database_koneksi, $koneksi);
  $Result1 = mysql_query($updateSQL, $koneksi) or die(mysql_error());

  $updateGoTo = "dataPelanggan.php?PelangganID=" . $row_pelanggan['PelangganID'] . "";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
}

$colname_pelanggan = "-1";
if (isset($_GET['PelangganID'])) {
  $colname_pelanggan = $_GET['PelangganID'];
}
mysql_select_db($database_koneksi, $koneksi);
$query_pelanggan = sprintf("SELECT * FROM pelanggan WHERE PelangganID LIKE %s", GetSQLValueString("%" . $colname_pelanggan . "%", "text"));
$pelanggan = mysql_query($query_pelanggan, $koneksi) or die(mysql_error());
$row_pelanggan = mysql_fetch_assoc($pelanggan);
$totalRows_pelanggan = mysql_num_rows($pelanggan);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<table width="466" border="1" align="center">
  <tr style="background-color:#0cc">
    <td width="460" height="58" align="center"><b>UPDATE PELANGGAN</b></td>
  </tr>
  <tr>
    <td height="213" valign="top">&nbsp;
      <form action="<?php echo $editFormAction; ?>" method="post" name="form1" id="form1">
        <table align="center">
          <tr valign="baseline">
            <td nowrap="nowrap" align="right">Pelanggan ID :</td>
            <td><?php echo $row_pelanggan['PelangganID']; ?></td>
          </tr>
          <tr valign="baseline">
            <td nowrap="nowrap" align="right">Nama Pelanggan :</td>
            <td><input type="text" name="NamaPelanggan" value="<?php echo htmlentities($row_pelanggan['NamaPelanggan'], ENT_COMPAT, 'utf-8'); ?>" size="32" /></td>
          </tr>
          <tr valign="baseline">
            <td nowrap="nowrap" align="right">Alamat :</td>
            <td><input type="text" name="Alamat" value="<?php echo htmlentities($row_pelanggan['Alamat'], ENT_COMPAT, 'utf-8'); ?>" size="32" /></td>
          </tr>
          <tr valign="baseline">
            <td nowrap="nowrap" align="right">Nomor Telephone :</td>
            <td><input type="text" name="NomorTelephone" value="<?php echo htmlentities($row_pelanggan['NomorTelephone'], ENT_COMPAT, 'utf-8'); ?>" size="32" /></td>
          </tr>
          <tr valign="baseline">
            <td nowrap="nowrap" align="right">&nbsp;</td>
            <td><input type="submit" value="Update " /></td>
          </tr>
        </table>
        <input type="hidden" name="MM_update" value="form1" />
        <input type="hidden" name="PelangganID" value="<?php echo $row_pelanggan['PelangganID']; ?>" />
      </form>
    <p>&nbsp;</p></td>
  </tr>
</table>
</body>
</html>
<?php
mysql_free_result($pelanggan);
?>
