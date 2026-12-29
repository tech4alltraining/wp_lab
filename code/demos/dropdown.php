<?php
$cities = ["Kannur", "Mananthavady", "Kozhikode"];
$city = $_GET["city"] ?? "";
?>
<form method="get">
  <select name="city">
    <?php foreach ($cities as $c) { ?>
      <option><?php echo htmlspecialchars($c); ?></option>
    <?php } ?>
  </select>
  <button type="submit">Choose</button>
</form>
<?php
if ($city !== "") {
    if (in_array($city, $cities, true)) {
        echo "<p>You chose " . htmlspecialchars($city) . "</p>";
    } else {
        echo "<p>That city is not in the list.</p>";
    }
}
