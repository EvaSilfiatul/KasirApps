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

$maxRows_loginP = 10;
$pageNum_loginP = 0;
if (isset($_GET['pageNum_loginP'])) {
  $pageNum_loginP = $_GET['pageNum_loginP'];
}
$startRow_loginP = $pageNum_loginP * $maxRows_loginP;

mysql_select_db($database_koneksi, $koneksi);
$query_loginP = "SELECT * FROM login";
$query_limit_loginP = sprintf("%s LIMIT %d, %d", $query_loginP, $startRow_loginP, $maxRows_loginP);
$loginP = mysql_query($query_limit_loginP, $koneksi) or die(mysql_error());
$row_loginP = mysql_fetch_assoc($loginP);

if (isset($_GET['totalRows_loginP'])) {
  $totalRows_loginP = $_GET['totalRows_loginP'];
} else {
  $all_loginP = mysql_query($query_loginP);
  $totalRows_loginP = mysql_num_rows($all_loginP);
}
$totalPages_loginP = ceil($totalRows_loginP/$maxRows_loginP)-1;
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<table border="1" cellpadding="1" cellspacing="1">
  <tr>
    <td>Username</td>
    <td>Password</td>
  </tr>
  <?php do { ?>
    <tr>
      <td><?php echo $row_loginP['Username']; ?></td>
      <td><?php echo $row_loginP['Password']; ?></td>
    </tr>
    <?php } while ($row_loginP = mysql_fetch_assoc($loginP)); ?>
</table>
<p><a href="LoginPetugas.php">LOGOUT</a></p>
</body>
</html>
<?php
mysql_free_result($loginP);
?>
