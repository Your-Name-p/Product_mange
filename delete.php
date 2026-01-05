<?php
include "conn.php";

if (isset($_GET["id"])) {
    $nid = $_GET["id"];
    $sql=$con->prepare("delete from product where id = ?");
    $sql->bind_param("i",$nid);
    if ($sql->execute()) {
        header("location:dashboard.php");
        exit();
    }
}

?>