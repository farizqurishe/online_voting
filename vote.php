<?php
session_start();
include 'db.php';

// Check election status
$statusRes = mysqli_query($conn, "SELECT status FROM election_status WHERE id=1");
$statusRow = mysqli_fetch_assoc($statusRes);

if ($statusRow['status'] == 'closed') {
    echo "<script>alert('Election is closed'); window.location='result.php';</script>";
    exit();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$voter_id = $_SESSION['user_id'];
$election_id = 1;

$check = mysqli_query($conn, "SELECT * FROM votes WHERE voter_id = $voter_id");
$alreadyVoted = mysqli_num_rows($check) > 0;


// Handle vote
if (isset($_POST['vote'])) {

    if (!isset($_POST['candidate'])) {
        echo "<script>alert('Please select a candidate');</script>";
    } else {

        $candidate = $_POST['candidate'];

        // Check if user already voted
        $check = mysqli_query($conn, "SELECT * FROM votes WHERE voter_id = $voter_id");

        if (mysqli_num_rows($check) > 0) {
            echo "<script>alert('You have already voted');</script>";
        } else {

            $query = "INSERT INTO votes VALUES (NULL, $election_id, $voter_id, $candidate)";

            if (mysqli_query($conn, $query)) {
                echo "<script>alert('Vote submitted successfully');</script>";
            } else {
                echo "<script>alert('Error submitting vote');</script>";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="css/style.css">

    <title>Vote</title>
    <style>

       .box {
    background: #fff;
    width: 80%;
    max-width: 1100px;
    margin: 40px auto;
    padding: 20px;
    border-radius: 10px;
}

        .candidate {
            display: flex;
            align-items: center;
            gap: 15px;
            background: #f2f2f2;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        .candidate img {
            width: 100px;
            height: 120px;
            object-fit: cover;
            border: 2px solid #000;
        }

        .candidate-info {
            text-align: left;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #2575fc;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        a {
            display: block;
            text-align: center;
            margin-top: 10px;
            color: white;
            text-decoration: none;
        }
    </style>
</head>
<body>

<form method="post" class="box">
    

    <h2>Vote for Candidate</h2>

    <?php
    $result = mysqli_query($conn, "SELECT * FROM candidates");

    while ($row = mysqli_fetch_assoc($result)) { ?>
    <div class="candidate">

        <label class="candidate-label">
            <input 
                type="radio" 
                name="candidate" 
                value="<?php echo $row['candidate_id']; ?>" 
                <?php if($alreadyVoted) echo "disabled"; ?> 
                required
            >

            <img src="uploads/<?php echo trim($row['photo']); ?>">

            <div class="candidate-info">
                <b><?php echo $row['name']; ?></b><br>
                <?php echo $row['details']; ?>
            </div>
        </label>

    </div>
<?php } ?>


    <?php if($alreadyVoted){ ?>
    <button type="button" disabled>You have already voted</button>
<?php } else { ?>
    <button type="submit" name="vote">Submit Vote</button>
<?php } ?>

</form>

<a href="result.php">View Result</a>
<a href="logout.php">Logout</a>


</body>
</html>
