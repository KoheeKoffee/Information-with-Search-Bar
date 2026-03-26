<!DOCTYPE HTML>
<?php
session_start();

if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true) {
    header("Location: login.php");
    exit();
}
$host = "localhost";
$username = "root";
$password = "";
$dbname = "info_data";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

if (isset($_POST["submit"])) {
    $name     = $_POST["name"];
    $address  = $_POST["address"];
    $age      = $_POST["age"];
    $gender   = $_POST["gender"];
    $birthday = $_POST["birthday"];

    try {
        $stmt = $conn->prepare("INSERT INTO information (name, address, age, gender, birthday) VALUES (:name, :address, :age, :gender, :birthday)");
        $stmt->execute([
            ':name'     => $name,
            ':address'  => $address,
            ':age'      => $age,
            ':gender'   => $gender,
            ':birthday' => $birthday,
        ]);
        $_SESSION['message']   = "Record added successfully!";
        $_SESSION['popupType'] = "success";
    } catch (PDOException $e) {
        $_SESSION['message']   = "Error adding record: " . $e->getMessage();
        $_SESSION['popupType'] = "error";
    }
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

$message   = $_SESSION['message']   ?? null;
$popupType = $_SESSION['popupType'] ?? null;
unset($_SESSION['message'], $_SESSION['popupType']);

$search      = isset($_GET["search"]) ? trim($_GET["search"]) : "";
$information = [];

try {
    if ($search !== "") {
        $stmt = $conn->prepare("SELECT * FROM information WHERE 
            name     LIKE :search OR 
            address  LIKE :search OR 
            age      LIKE :search OR 
            gender   LIKE :search OR 
            birthday LIKE :search");
        $stmt->execute([':search' => '%' . $search . '%']);
    } else {
        $stmt = $conn->query("SELECT * FROM information");
    }
    $information = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $message   = "Error loading records: " . $e->getMessage();
    $popupType = "error";
}
?>

<html>
<head>
    <title>INFORMATION FORM</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="page-layout">

    <div class="left-panel">

        <?php if (isset($message)): ?>
            <div class="popup <?php echo $popupType; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <div class="form-container">
            <form method="post" action="">
                <label>Name</label><br>
                <input type="text" name="name" required><br><br>

                <label>Address</label><br>
                <input type="text" name="address" required><br><br>

                <label>Age</label><br>
                <input type="number" name="age" required><br><br>

                <label>Gender</label><br>
                <select name="gender">
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Others">Others</option>
                </select><br><br>

                <label>Birthday</label><br>
                <input type="date" name="birthday" required><br><br>

                <button type="submit" name="submit">Submit</button>
            </form>
        </div>

    </div>

    <div class="right-panel">
        <a href="login.php" class="logout-btn">Logout</a>
        <div class="search-container">
            <form method="GET" action="">
                <input 
                    type="text" 
                    name="search" 
                    placeholder="Search by name, address, gender..." 
                    value="<?php echo htmlspecialchars($search); ?>"
                >
                <button type="submit">Search</button>
                <?php if ($search !== ""): ?>
                    <a href="<?php echo $_SERVER['PHP_SELF']; ?>" class="clear-btn">Clear</a>
                <?php endif; ?>
            </form>
        </div>

        <?php if ($search !== ""): ?>
            <p class="search-results-info">
                Found <strong><?php echo count($information); ?></strong> result(s) for 
                "<strong><?php echo htmlspecialchars($search); ?></strong>"
            </p>
        <?php endif; ?>

        <?php if (count($information) > 0): ?>
        <table>
            <tr>
                <th>ID No#</th>
                <th>Name</th>
                <th>Address</th>
                <th>Age</th>
                <th>Gender</th>
                <th>Birthday</th>
            </tr>
            <?php foreach ($information as $row): ?>
            <tr>
                <td><?php echo sprintf('%03d', $row['ID']); ?></td>
                <td><?php echo highlightSearch(htmlspecialchars($row['name']), $search); ?></td>
                <td><?php echo highlightSearch(htmlspecialchars($row['address']), $search); ?></td>
                <td><?php echo highlightSearch(htmlspecialchars($row['age']), $search); ?></td>
                <td><?php echo highlightSearch(htmlspecialchars($row['gender']), $search); ?></td>
                <td><?php echo highlightSearch(htmlspecialchars($row['birthday']), $search); ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php else: ?>
            <p style="color:black;">
                <?php echo $search !== "" ? "No records matched your search." : "No records found."; ?>
            </p>
        <?php endif; ?>

    </div>

</div>

</body>
</html>

<?php
function highlightSearch($text, $search) {
    if ($search === "") return $text;
    return preg_replace(
        '/(' . preg_quote(htmlspecialchars($search), '/') . ')/i',
        '<span class="highlight">$1</span>',
        $text
    );
}
?>