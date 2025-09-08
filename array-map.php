<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kalkulator Biru Lucu</title>
  <style>
    body{background:#e3f2fd;font-family:Arial, sans-serif;display:flex;justify-content:center;align-items:center;height:100vh;}
    .calc{background:#bbdefb;padding:20px;border-radius:15px;box-shadow:0 4px 10px rgba(0,0,0,0.1);}
    h2{color:#0d47a1;text-align:center;}
    input,select,button{padding:8px;margin:5px;border-radius:8px;border:1px solid #90caf9;}
    button{background:#1e88e5;color:white;border:none;cursor:pointer;}
    .result{margin-top:10px;padding:10px;background:#e1f5fe;border-radius:10px;color:#01579b;text-align:center;}
  </style>
</head>
<body>
  <div class="calc">
    <h2>Kalkulator Array</h2>
    <form method="post">
      <input type="number" name="a" placeholder="Angka 1" required>
      <select name="op">
        <option value="+">+</option>
        <option value="-">-</option>
        <option value="*">×</option>
        <option value="/">÷</option>
      </select>
      <input type="number" name="b" placeholder="Angka 2" required>
      <button type="submit">Hitung!</button>
    </form>

    <?php
    if($_SERVER['REQUEST_METHOD']==='POST'){
      $a = (float)$_POST['a'];
      $b = (float)$_POST['b'];
      $op = $_POST['op'];

      $result = array_map(function($x,$y) use($op){
        switch($op){
          case '+': return $x+$y;
          case '-': return $x-$y;
          case '*': return $x*$y;
          case '/': return $y!=0?$x/$y:'∞';
        }
      }, [$a], [$b]);

      echo "<div class='result'>Hasil: <strong>{$result[0]}</strong></div>";
    }
    ?>
  </div>
</body>
</html>
