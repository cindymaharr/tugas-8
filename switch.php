<?php
$hasil = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $a = $_POST['a'];
  $b = $_POST['b'];
  $op = $_POST['op'];
  switch ($op) {
    case '+': $hasil = $a + $b; break;
    case '-': $hasil = $a - $b; break;
    case '*': $hasil = $a * $b; break;
    case '/': $hasil = ($b==0) ? "Error: /0" : $a / $b; break;
    default: $hasil = "Operasi tidak dikenal";
  }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Kalkulator Ungu Biru Soft</title>
<style>
  body{
    background: linear-gradient(135deg,#c3d9ff,#e4c6ff);
    font-family: Arial, sans-serif;
    display:flex;justify-content:center;align-items:center;height:100vh;
  }
  form{
    background:#fff;
    padding:25px;
    border-radius:16px;
    box-shadow:0 8px 20px rgba(0,0,0,0.1);
    text-align:center;
    min-width:250px;
  }
  input,select,button{
    margin:6px;
    padding:10px 12px;
    border:1px solid #b0b8ff;
    border-radius:8px;
    font-size:14px;
  }
  input,select{width:70px;text-align:center}
  button{
    background:linear-gradient(135deg,#7d6bff,#6ec1ff);
    color:#fff;
    border:none;
    cursor:pointer;
    font-weight:bold;
    transition:0.2s;
  }
  button:hover{opacity:0.85}
  .hasil{
    margin-top:12px;
    background:#f3f5ff;
    padding:10px;
    border-radius:8px;
    font-size:16px;
    color:#4a4a7d;
    font-weight:bold;
  }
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
    <br>
    <button type="submit">Hitung</button>
    <div class="hasil">Hasil: <b><?= $hasil===''?'-':$hasil ?></b></div>
  </form>
</body>
</html>
