<!DOCTYPE html>
<html>
<head>
  <title>Factorial Calculator</title>
</head>
<body>
  <h2>Factorial Calculator</h2>

  <form method="post">
    Enter a number:
    <input type="text" name="number">
    <input type="submit" name="submit" value="Calculate">
  </form>

  <?php
  if ($_SERVER["REQUEST_METHOD"] == "POST") {
      if (isset($_POST['number']) && is_numeric($_POST['number'])) {
          $n = (int)$_POST['number'];
          $f = 1;

          for ($i = 1; $i <= $n; $i++) {
              $f = $f * $i;
          }

          echo "<p>Factorial of $n is $f</p>";
      } else {
          echo "<p>Please enter a valid number.</p>";
      }
  }
  ?>
</body>
</html>

