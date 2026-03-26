<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "myDB";

// Connect to database
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Get all tables
$tables = [];
$result = $conn->query("SHOW TABLES");
while ($row = $result->fetch_array()) {
  $tables[] = $row[0];
}

// Get selected table
$selectedTable = isset($_GET['table']) ? $_GET['table'] : 'teddy';
?>

<!DOCTYPE html>
<html>
<head>
  <title>View Database</title>
</head>
<body>

<h2>Select Table</h2>

<form method="GET">
  <select name="table">
    <option value="">-- Select a table --</option>
    <?php foreach ($tables as $table): ?>
      <option value="<?php echo $table; ?>" 
        <?php if ($table == $selectedTable) echo "selected"; ?>>
        <?php echo $table; ?>
      </option>
    <?php endforeach; ?>
  </select>
  <button type="submit">Show</button>
</form>

<hr>

<?php
// Show table data
if (!empty($selectedTable)) {
  $sql = "SELECT * FROM teddy";
  $result = $conn->query($sql);

  if ($result && $result->num_rows > 0) {
    echo "<table border='1'><tr>";

    // Headers
    while ($field = $result->fetch_field()) {
      echo "<th>{$field->name}</th>";
    }
    echo "</tr>";

    // Rows
    while ($row = $result->fetch_assoc()) {
      echo "<tr>";
      foreach ($row as $value) {
        echo "<td>$value</td>";
      }
      echo "</tr>";
    }

    echo "</table>";
  } else {
    echo "No data found or table is empty.";
  }
}

$conn->close();
?>

</body>
</html>