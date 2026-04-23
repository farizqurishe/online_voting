<?php
include 'db.php';

$query = "
SELECT candidates.name, COUNT(votes.vote_id) AS total
FROM candidates
LEFT JOIN votes ON candidates.candidate_id = votes.candidate_id
GROUP BY candidates.candidate_id
";

$result = mysqli_query($conn, $query);

$names = [];
$votes = [];

while ($row = mysqli_fetch_assoc($result)) {
    $names[] = $row['name'];
    $votes[] = $row['total'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Result</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<div class="box">
    <h2>Election Result</h2>

    <!-- NUMBERS -->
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

    <!-- GRAPH -->
   <canvas id="voteChart" style="width:350px; height:350px; margin:auto;"></canvas>

</div>

<script>
const ctx = document.getElementById('voteChart');

new Chart(ctx, {
    type: 'pie',   // change to 'pie' if you want pie chart
    data: {
        labels: <?php echo json_encode($names); ?>,
        datasets: [{
            label: 'Votes',
            data: <?php echo json_encode($votes); ?>,
            borderWidth: 1
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>

</body>
</html>
