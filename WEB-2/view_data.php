<?php
// view_data.php
$csvFile = __DIR__ . '/all_registrations.csv';

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>View Registered Students</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      padding: 20px;
      background: #f9f9f9;
    }
    table {
      border-collapse: collapse;
      width: 100%;
      margin-top: 20px;
      background: white;
    }
    th, td {
      padding: 12px;
      border: 1px solid #ddd;
      text-align: left;
    }
    th {
      background-color: #d4a574;
      color: white;
    }
    h1 {
      color: #b8956a;
      text-align: center;
    }
    .btn-container {
      text-align: center;
      margin-top: 30px;
    }
    button {
      background-color: #d4a574;
      border: none;
      padding: 12px 25px;
      color: white;
      cursor: pointer;
      border-radius: 5px;
      font-weight: bold;
    }
    button:hover {
      background-color: #b8956a;
    }
  </style>
</head>
<body>

<h1>Registered Students</h1>

<?php
if (!file_exists($csvFile)) {
    echo "<p>No registration data found.</p>";
} else {
    echo '<table>';
    if (($handle = fopen($csvFile, "r")) !== FALSE) {
        $row = 0;
        while (($data = fgetcsv($handle)) !== FALSE) {
            echo "<tr>";
            foreach ($data as $cell) {
                if ($row === 0) {
                    echo "<th>" . htmlspecialchars($cell) . "</th>";
                } else {
                    echo "<td>" . htmlspecialchars($cell) . "</td>";
                }
            }
            echo "</tr>";
            $row++;
        }
        fclose($handle);
    }
    echo '</table>';
}
?>

<div class="btn-container">
  <button onclick="window.location.href='index.html'">Back to Registration</button>
</div>

</body>
</html>
