<?php
include("../config/db.php");

$type = $_GET['type'] ?? '';
$id = $_GET['id'] ?? '';

if($type=='client'){
    mysqli_query($conn,"DELETE FROM clients WHERE client_id=$id");
} elseif($type=='freelancer'){
    mysqli_query($conn,"DELETE FROM freelancers WHERE freelancer_id=$id");
} elseif($type=='job'){
    mysqli_query($conn,"DELETE FROM jobs WHERE job_id=$id");
} elseif($type=='proposal'){
    mysqli_query($conn,"DELETE FROM proposals WHERE proposal_id=$id");
}

header("Location: index.php");
