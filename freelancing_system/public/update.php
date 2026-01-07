<?php
include("../config/db.php");

$type = $_GET['type'] ?? '';
$id = $_GET['id'] ?? '';

if($_SERVER['REQUEST_METHOD']=='POST'){
    if($type=='client'){
        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $company_name = $_POST['company_name'];
        mysqli_query($conn,"UPDATE clients SET name='$name', email='$email', phone='$phone', company_name='$company_name' WHERE client_id=$id");
    } elseif($type=='freelancer'){
        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $skills = $_POST['skills'];
        $exp = $_POST['experience_years'];
        mysqli_query($conn,"UPDATE freelancers SET name='$name', email='$email', phone='$phone', skills='$skills', experience_years='$exp' WHERE freelancer_id=$id");
    } elseif($type=='job'){
        $title = $_POST['title'];
        $desc = $_POST['description'];
        $budget = $_POST['budget'];
        $status = $_POST['status'];
        mysqli_query($conn,"UPDATE jobs SET title='$title', description='$desc', budget='$budget', status='$status' WHERE job_id=$id");
    }
    header("Location: index.php");
}

// Fetch existing data
if($type=='client'){
    $data = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM clients WHERE client_id=$id"));
} elseif($type=='freelancer'){
    $data = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM freelancers WHERE freelancer_id=$id"));
} elseif($type=='job'){
    $data = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM jobs WHERE job_id=$id"));
}
?>

<h2>Edit <?php echo ucfirst($type); ?></h2>

<form method="POST">
<?php if($type=='client'){ ?>
    Name: <input type="text" name="name" value="<?php echo $data['name'];?>" required><br>
    Email: <input type="email" name="email" value="<?php echo $data['email'];?>" required><br>
    Phone: <input type="text" name="phone" value="<?php echo $data['phone'];?>"><br>
    Company: <input type="text" name="company_name" value="<?php echo $data['company_name'];?>"><br>
<?php } elseif($type=='freelancer'){ ?>
    Name: <input type="text" name="name" value="<?php echo $data['name'];?>" required><br>
    Email: <input type="email" name="email" value="<?php echo $data['email'];?>" required><br>
    Phone: <input type="text" name="phone" value="<?php echo $data['phone'];?>"><br>
    Skills: <input type="text" name="skills" value="<?php echo $data['skills'];?>"><br>
    Experience: <input type="number" name="experience_years" value="<?php echo $data['experience_years'];?>"><br>
<?php } elseif($type=='job'){ ?>
    Title: <input type="text" name="title" value="<?php echo $data['title'];?>" required><br>
    Description: <textarea name="description"><?php echo $data['description'];?></textarea><br>
    Budget: <input type="number" name="budget" value="<?php echo $data['budget'];?>" required><br>
    Status: 
    <select name="status">
        <option value="open" <?php if($data['status']=='open') echo 'selected';?>>Open</option>
        <option value="assigned" <?php if($data['status']=='assigned') echo 'selected';?>>Assigned</option>
        <option value="completed" <?php if($data['status']=='completed') echo 'selected';?>>Completed</option>
    </select><br>
<?php } ?>
<input type="submit" value="Update">
</form>
