<h2>Заявки</h2>
<?php
$file = __DIR__ . '/../data/submissions.csv';
if (is_file($file)) {
  echo "<table><tr><th>Дата</th><th>Имя</th><th>Сообщение</th></tr>";
  $rows = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
  foreach (array_reverse($rows) as $line) {
    [$dt,$name,$msg] = array_map('trim', explode(',', $line, 3));
    echo "<tr><td>".htmlspecialchars($dt)."</td><td>".htmlspecialchars($name)."</td><td>".htmlspecialchars($msg)."</td></tr>";
  }
  echo "</table>";
} else {
  echo "<p>Пока нет записей. Оставь сообщение на вкладке «Форма».</p>";
}
?>
