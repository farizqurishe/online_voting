<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}
if (isset($_POST['reset'])) {
    mysqli_query($conn, "TRUNCATE TABLE votes");
    echo "<script>alert('Election has been RESET successfully');</script>";
}

$message = "";

// Handle election open/close
if (isset($_POST['close'])) {
    mysqli_query($conn, "UPDATE election_status SET status='closed' WHERE id=1");
    $message = "Election has been CLOSED successfully";
}

if (isset($_POST['open'])) {
    mysqli_query($conn, "UPDATE election_status SET status='open' WHERE id=1");
    $message = "Election has been OPENED successfully";
}

// Get current status
$res = mysqli_query($conn, "SELECT status FROM election_status WHERE id=1");
$row = mysqli_fetch_assoc($res);
$status = $row['status'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Panel</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php
// ✅ SHOW MESSAGE
if ($message != "") {
    echo "<script>alert('$message');</script>";
}
?>

<div class="box">
<h2>Add Candidate</h2>

<form action="add_candidate.php" method="post" enctype="multipart/form-data">
    <input type="text" name="name" placeholder="Candidate Name" required>
    <textarea name="details" placeholder="Candidate Details" required></textarea>
    <input type="file" name="photo" required>
    <button>Add Candidate</button>
</form>

<hr>

<h3>Existing Candidates</h3>

<?php
$result = mysqli_query($conn,"SELECT * FROM candidates");

while($row = mysqli_fetch_assoc($result)){
    echo "<div>";
    echo "<img src='uploads/".$row['photo']."' width='80'><br>";
    echo "<b>".$row['name']."</b><br>";
    echo $row['details']."<br>";
    echo "<a href='delete_candidate.php?id=".$row['candidate_id']."'>Delete</a>";
    echo "</div><hr>";
}
?>

<hr>
<?php
// VOTERS LIST
$voters = mysqli_query($conn, "
SELECT users.name AS voter_name, candidates.name AS candidate_name
FROM votes
JOIN users ON votes.voter_id = users.user_id
JOIN candidates ON votes.candidate_id = candidates.candidate_id
");

// RESULT COUNT
$results = mysqli_query($conn, "
SELECT candidates.name, COUNT(votes.vote_id) AS total
FROM candidates
LEFT JOIN votes ON candidates.candidate_id = votes.candidate_id
GROUP BY candidates.candidate_id
");

$names = [];
$votes = [];

while ($r = mysqli_fetch_assoc($results)) {
    $names[] = $r['name'];
    $votes[] = $r['total'];
}
?>
<hr>
<h2>Voters List</h2>

<table border="1" width="100%" cellpadding="5">
<tr>
    <th>Voter Name</th>
    <th>Voted For</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($voters)) { ?>
<tr>
    <td><?php echo $row['voter_name']; ?></td>
    <td><?php echo $row['candidate_name']; ?></td>
</tr>
<?php } ?>
</table>

<hr>
<h2>Election Result</h2>

<table border="1" width="100%" cellpadding="5">
<tr>
    <th>Candidate</th>
    <th>Total Votes</th>
</tr>

<?php for ($i=0; $i<count($names); $i++) { ?>
<tr>
    <td><?php echo $names[$i]; ?></td>
    <td><?php echo $votes[$i]; ?></td>
</tr>
<?php } ?>
</table>

<br>
<canvas id="voteChart" style="width:350px; height:350px; margin:auto;"></canvas>


<form method="post">
    <h3>Election Status: <?php echo strtoupper($status); ?></h3>

    <button type="submit" name="open">Open Election</button>
    <button type="submit" name="close">Close Election</button>
</form>




<a href="admin_logout.php" class="btn">Logout</a>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('voteChart');

new Chart(ctx, {
    type: 'pie',   // PIE CHART
    data: {
        labels: <?php echo json_encode($names); ?>,
        datasets: [{
            data: <?php echo json_encode($votes); ?>,
            borderWidth: 1
        }]
    }
});
</script>
<form method="post">
    <button name="reset" onclick="return confirm('Are you sure you want to reset election?')">
        Reset Election
    </button>
</form>

</body>
</html>
