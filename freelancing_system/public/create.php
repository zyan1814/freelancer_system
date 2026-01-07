<?php
include("../config/db.php");

$type = $_GET['type'] ?? '';

if($_SERVER['REQUEST_METHOD']=='POST'){
    if($type=='client'){
        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $company_name = $_POST['company_name'];
        mysqli_query($conn,"INSERT INTO clients (name,email,phone,company_name) VALUES ('$name','$email','$phone','$company_name')");
    } elseif($type=='freelancer'){
        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $skills = $_POST['skills'];
        $exp = $_POST['experience_years'];
        mysqli_query($conn,"INSERT INTO freelancers (name,email,phone,skills,experience_years) VALUES ('$name','$email','$phone','$skills','$exp')");
    } elseif($type=='job'){
        $client_id = $_POST['client_id'];
        $title = $_POST['title'];
        $desc = $_POST['description'];
        $budget = $_POST['budget'];
        mysqli_query($conn,"INSERT INTO jobs (client_id,title,description,budget) VALUES ('$client_id','$title','$desc','$budget')");
    }
    header("Location: index.php");
}
?>

<h2>Add <?php echo ucfirst($type); ?></h2>

<form method="POST">
<?php if($type=='client'){ ?>
    Name: <input type="text" name="name" required><br>
    Email: <input type="email" name="email" required><br>
    Phone: <input type="text" name="phone"><br>
    Company: <input type="text" name="company_name"><br>
<?php } elseif($type=='freelancer'){ ?>
    Name: <input type="text" name="name" required><br>
    Email: <input type="email" name="email" required><br>
    Phone: <input type="text" name="phone"><br>
    Skills: <input type="text" name="skills"><br>
    Experience (years): <input type="number" name="experience_years"><br>
<?php } elseif($type=='job'){ ?>
    Client: <select name="client_id">
        <?php
        $clients = mysqli_query($conn,"SELECT * FROM clients");
        while($c=mysqli_fetch_assoc($clients)){
            echo "<option value='{$c['client_id']}'>{$c['name']}</option>";
        }
        ?>
    </select><br>
    Title: <input type="text" name="title" required><br>
    Description: <textarea name="description" required></textarea><br>
    Budget: <input type="number" name="budget" required><br>
<?php } ?>
<input type="submit" value="Add">
</form>
