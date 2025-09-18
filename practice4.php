<?php
// Practice 4 – PHP table
// read N and print 1..N table with headers
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Practice 4 – PHP Table</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <header>
    <h1>Multiplication Table</h1>
    <p>Enter a positive number and submit.</p>
  </header>

  <main class="card">
    <form method="get">
      <label for="n">Max number (N)</label>
      <input type="number" id="n" name="n" min="1"
             value="<?php echo isset($_GET['n']) ? htmlspecialchars($_GET['n']) : '5'; ?>">
      <button type="submit">Make Table</button>
    </form>
  </main>

  <main class="card">
<?php
  // get N (default 5)
  $N = 5;
  if (isset($_GET['n'])) {
    $N = intval($_GET['n']);
    if ($N < 1) $N = 1;
  }

  // build table
  echo "<table>";
  // top header row
  echo "<tr><th>&times;</th>";
  for ($c = 1; $c <= $N; $c++) {
    echo "<th>$c</th>";
  }
  echo "</tr>";

  // rows
  for ($r = 1; $r <= $N; $r++) {
    echo "<tr>";
    echo "<th>$r</th>"; // row header
    for ($c = 1; $c <= $N; $c++) {
      echo "<td>" . ($r * $c) . "</td>";
    }
    echo "</tr>";
  }
  echo "</table>";
?>
  </main>
</body>
</html>

