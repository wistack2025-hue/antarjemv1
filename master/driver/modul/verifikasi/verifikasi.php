<?php
 $driver_kode;
$sql = "SELECT status_verifikasi FROM ajverifikasi WHERE kode_driver = '$driver_kode'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $status = $row['status_verifikasi'];
    
    if ($status == 1) {
        include'verifikasiproses.php';
      //echo  $message = "Sedang diverifikasi";
      //  $alert_class = "alert-warning";
    } elseif ($status == 2) {
        include'verifikasisuccess.php';
        //echo $message = "Telah diverifikasi";
        //$alert_class = "alert-success";
    } else {
       // $message = "Status verifikasi tidak dikenal";
       // $alert_class = "alert-secondary";
    }
} else {
   include'verifikasiform.php';
}

mysqli_close($conn);
?>
