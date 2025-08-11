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

$maxRows_login = 10;
$pageNum_login = 0;
if (isset($_GET['pageNum_login'])) {
  $pageNum_login = $_GET['pageNum_login'];
}
$startRow_login = $pageNum_login * $maxRows_login;

mysql_select_db($database_koneksi, $koneksi);
$query_login = "SELECT * FROM login";
$query_limit_login = sprintf("%s LIMIT %d, %d", $query_login, $startRow_login, $maxRows_login);
$login = mysql_query($query_limit_login, $koneksi) or die(mysql_error());
$row_login = mysql_fetch_assoc($login);

if (isset($_GET['totalRows_login'])) {
  $totalRows_login = $_GET['totalRows_login'];
} else {
  $all_login = mysql_query($query_login);
  $totalRows_login = mysql_num_rows($all_login);
}
$totalPages_login = ceil($totalRows_login/$maxRows_login)-1;
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<table width="366" border="1" cellpadding="1" cellspacing="1">
  <tr>
    <td width="134">Username</td>
    <td width="133">Password</td>
  </tr>
  <?php do { ?>
    <tr>
      <td><?php echo $row_login['Username']; ?></td>
      <td><?php echo $row_login['Password']; ?></td>
    </tr>
    <?php } while ($row_login = mysql_fetch_assoc($login)); ?>
</table>
<p><a href="loginAdmin.php">LOGOUT</a></p>
</body>
</html>
<?php
mysql_free_result($login);
?>
