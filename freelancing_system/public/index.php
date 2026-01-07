<?php
include("../config/db.php");

// Handle form submissions
if($_SERVER['REQUEST_METHOD']=='POST'){

    if(isset($_POST['add_client'])){
        $name = $_POST['client_name'];
        $email = $_POST['client_email'];
        $phone = $_POST['client_phone'];
        $company = $_POST['client_company'];
        $check = mysqli_query($conn,"SELECT * FROM clients WHERE email='$email'");
        $message = mysqli_num_rows($check) > 0 ? "Error: Client email already exists!" : "Client added successfully!";
        if(mysqli_num_rows($check) == 0){
            mysqli_query($conn,"INSERT INTO clients (name,email,phone,company_name) VALUES ('$name','$email','$phone','$company')");
        }
    }

    if(isset($_POST['add_freelancer'])){
        $name = $_POST['freelancer_name'];
        $email = $_POST['freelancer_email'];
        $phone = $_POST['freelancer_phone'];
        $skills = $_POST['freelancer_skills'];
        $exp = $_POST['freelancer_exp'];
        $check = mysqli_query($conn,"SELECT * FROM freelancers WHERE email='$email'");
        $message = mysqli_num_rows($check) > 0 ? "Error: Freelancer email already exists!" : "Freelancer added successfully!";
        if(mysqli_num_rows($check) == 0){
            mysqli_query($conn,"INSERT INTO freelancers (name,email,phone,skills,experience_years) VALUES ('$name','$email','$phone','$skills','$exp')");
        }
    }

    if(isset($_POST['add_job'])){
        $client_id = $_POST['job_client_id'];
        $title = $_POST['job_title'];
        $desc = $_POST['job_desc'];
        $budget = $_POST['job_budget'];
        mysqli_query($conn,"INSERT INTO jobs (client_id,title,description,budget) VALUES ('$client_id','$title','$desc','$budget')");
        $message = "Job added successfully!";
    }
}

if(isset($_GET['delete_type']) && isset($_GET['id'])){
    $type = $_GET['delete_type'];
    $id = $_GET['id'];
    if($type=='client') mysqli_query($conn,"DELETE FROM clients WHERE client_id=$id");
    if($type=='freelancer') mysqli_query($conn,"DELETE FROM freelancers WHERE freelancer_id=$id");
    if($type=='job') mysqli_query($conn,"DELETE FROM jobs WHERE job_id=$id");
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Freelancer Management Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
<style>
/* ===== General ===== */
body{
    font-family: 'Roboto', sans-serif;
    margin: 0;
    padding: 0;
    background: #f0f2f5;
    color: #333;
}
h1{
    text-align: center;
    padding: 20px 0;
    color: #1d4ed8;
    font-weight: 700;
}
.container{
    width: 95%;
    max-width: 1200px;
    margin: 0 auto;
}

/* ===== Buttons ===== */
button{
    padding: 12px 25px;
    margin: 10px 5px 20px 0;
    border-radius: 8px;
    border: none;
    font-weight: 500;
    cursor: pointer;
    color: white;
    background: linear-gradient(90deg,#3b82f6,#2563eb);
    transition: all 0.3s ease;
}
button:hover{
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}

/* ===== Message ===== */
.message{
    color: #059669;
    font-weight: bold;
    margin: 15px 0;
    text-align:center;
}
.error{
    color: #b91c1c;
    font-weight: bold;
    margin: 15px 0;
    text-align:center;
}

/* ===== Modal ===== */
.modal{
    display:none;
    position:fixed;
    top:0; left:0;
    width:100%; height:100%;
    background: rgba(0,0,0,0.6);
    justify-content:center;
    align-items:center;
    z-index: 10;
}
.modal-content{
    background:white;
    padding:25px 30px;
    border-radius:12px;
    width: 400px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    position: relative;
}
.modal-content h3{
    margin-top:0;
    color: #1d4ed8;
}
.close{
    position:absolute;
    top:15px; right:20px;
    font-size: 20px;
    font-weight: bold;
    cursor:pointer;
    color:#555;
}

/* ===== Form ===== */
.modal-content input, 
.modal-content select, 
.modal-content textarea{
    width:100%;
    padding:10px 12px;
    margin:10px 0;
    border:1px solid #ccc;
    border-radius:6px;
}
.modal-content input[type="submit"]{
    background:#10b981;
    color:white;
    font-weight:bold;
    border:none;
    border-radius:8px;
    cursor:pointer;
    transition: all 0.3s ease;
}
.modal-content input[type="submit"]:hover{
    background:#059669;
}

/* ===== Tables ===== */
table{
    width:100%;
    border-collapse: collapse;
    margin-bottom:50px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    border-radius:10px;
    overflow:hidden;
    background:white;
}
th, td{
    padding:12px 15px;
    text-align:left;
}
th{
    background: #3b82f6;
    color:white;
    font-weight:500;
}
tr:nth-child(even){
    background:#f9fafb;
}
tr:hover{
    background:#e0f2fe;
}
a{
    text-decoration:none;
    color:#2563eb;
    font-weight:500;
}
a:hover{
    text-decoration:underline;
}

/* ===== Responsive ===== */
@media(max-width:600px){
    .modal-content{width:90%;}
    table, th, td{font-size:13px;}
    button{width:100%; margin:10px 0;}
}
</style>
<script>
function openModal(id){ document.getElementById(id).style.display='flex'; }
function closeModal(id){ document.getElementById(id).style.display='none'; }
</script>
</head>
<body>

<div class="container">
<h1>Freelancer Management Dashboard</h1>

<?php 
if(isset($message)){
    echo strpos($message,'Error')!==false ? "<p class='error'>$message</p>" : "<p class='message'>$message</p>";
}
?>

<!-- Buttons -->
<button onclick="openModal('client_modal')">Add Client</button>
<button onclick="openModal('freelancer_modal')">Add Freelancer</button>
<button onclick="openModal('job_modal')">Add Job</button>

<!-- ===== Modals ===== -->
<div class="modal" id="client_modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('client_modal')">&times;</span>
        <h3>Add Client</h3>
        <form method="POST">
            <input type="text" name="client_name" placeholder="Name" required>
            <input type="email" name="client_email" placeholder="Email" required>
            <input type="text" name="client_phone" placeholder="Phone">
            <input type="text" name="client_company" placeholder="Company">
            <input type="submit" name="add_client" value="Add Client">
        </form>
    </div>
</div>

<div class="modal" id="freelancer_modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('freelancer_modal')">&times;</span>
        <h3>Add Freelancer</h3>
        <form method="POST">
            <input type="text" name="freelancer_name" placeholder="Name" required>
            <input type="email" name="freelancer_email" placeholder="Email" required>
            <input type="text" name="freelancer_phone" placeholder="Phone">
            <input type="text" name="freelancer_skills" placeholder="Skills">
            <input type="number" name="freelancer_exp" placeholder="Experience (years)">
            <input type="submit" name="add_freelancer" value="Add Freelancer">
        </form>
    </div>
</div>

<div class="modal" id="job_modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('job_modal')">&times;</span>
        <h3>Add Job</h3>
        <form method="POST">
            <select name="job_client_id">
                <?php
                $clients = mysqli_query($conn,"SELECT * FROM clients");
                while($c=mysqli_fetch_assoc($clients)){
                    echo "<option value='{$c['client_id']}'>{$c['name']}</option>";
                }
                ?>
            </select>
            <input type="text" name="job_title" placeholder="Job Title" required>
            <textarea name="job_desc" placeholder="Job Description" required></textarea>
            <input type="number" name="job_budget" placeholder="Budget" required>
            <input type="submit" name="add_job" value="Add Job">
        </form>
    </div>
</div>

<!-- ===== Tables ===== -->
<h2>Clients</h2>
<table>
<tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Company</th><th>Actions</th></tr>
<?php
$clients = mysqli_query($conn,"SELECT * FROM clients");
while($c=mysqli_fetch_assoc($clients)){
    echo "<tr>
        <td>{$c['client_id']}</td>
        <td>{$c['name']}</td>
        <td>{$c['email']}</td>
        <td>{$c['phone']}</td>
        <td>{$c['company_name']}</td>
        <td>
            <a href='update.php?type=client&id={$c['client_id']}'>Edit</a> | 
            <a href='?delete_type=client&id={$c['client_id']}' onclick='return confirm(\"Delete this client?\");'>Delete</a>
        </td>
    </tr>";
}
?>
</table>

<h2>Freelancers</h2>
<table>
<tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Skills</th><th>Experience</th><th>Actions</th></tr>
<?php
$freelancers = mysqli_query($conn,"SELECT * FROM freelancers");
while($f=mysqli_fetch_assoc($freelancers)){
    echo "<tr>
        <td>{$f['freelancer_id']}</td>
        <td>{$f['name']}</td>
        <td>{$f['email']}</td>
        <td>{$f['phone']}</td>
        <td>{$f['skills']}</td>
        <td>{$f['experience_years']}</td>
        <td>
            <a href='update.php?type=freelancer&id={$f['freelancer_id']}'>Edit</a> | 
            <a href='?delete_type=freelancer&id={$f['freelancer_id']}' onclick='return confirm(\"Delete this freelancer?\");'>Delete</a>
        </td>
    </tr>";
}
?>
</table>

<h2>Jobs</h2>
<table>
<tr><th>ID</th><th>Client</th><th>Title</th><th>Description</th><th>Budget</th><th>Actions</th></tr>
<?php
$jobs = mysqli_query($conn,"SELECT j.*, c.name as client_name FROM jobs j JOIN clients c ON j.client_id=c.client_id");
while($j=mysqli_fetch_assoc($jobs)){
    echo "<tr>
        <td>{$j['job_id']}</td>
        <td>{$j['client_name']}</td>
        <td>{$j['title']}</td>
        <td>{$j['description']}</td>
        <td>{$j['budget']}</td>
        <td>
            <a href='update.php?type=job&id={$j['job_id']}'>Edit</a> | 
            <a href='?delete_type=job&id={$j['job_id']}' onclick='return confirm(\"Delete this job?\");'>Delete</a>
        </td>
    </tr>";
}
?>
</table>

</div>
</body>
</html>
