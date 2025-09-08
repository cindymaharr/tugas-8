<?php
$hasil = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $a = $_POST['a'];
  $b = $_POST['b'];
  $op = $_POST['op'];
  if ($op == '+') $hasil = $a + $b;
  else if ($op == '-') $hasil = $a - $b;
  else if ($op == '*') $hasil = $a * $b;
  else if ($op == '/') $hasil = ($b==0) ? "Error: /0" : $a / $b;
  else $hasil = 'Operasi tidak dikenal';
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Kalkulator If Else</title>
<style>
  body{background:#ffeaf4;font-family:Arial;display:flex;justify-content:center;align-items:center;height:100vh}
  form{background:#ffd6e8;padding:20px;border-radius:12px;box-shadow:0 4px 10px rgba(255,105,180,0.2)}
  input,select,button{margin:5px;padding:8px;border:1px solid #ffb3c6;border-radius:6px}
  button{background:#ff8fb1;color:#fff;border:none;cursor:pointer}
  .hasil{margin-top:10px;background:#fff0f5;padding:8px;border-radius:6px;text-align:center}
</style>
</head>
<body>
  <form method="post">
    <input type="number" name="a" placeholder="Angka 1" required>
    <select name="op">
      <option value="+">+</option>
      <option value="-">-</option>
      <option value="*">×</option>
      <option value="/">÷</option>
    </select>
    <input type="number" name="b" placeholder="Angka 2" required>
    <button type="submit">Hitung</button>
    <div class="hasil">Hasil: <b><?= $hasil===''?'-':$hasil ?></b></div>
  </form>
</body>
</html>
