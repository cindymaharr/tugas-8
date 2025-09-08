<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kalkulator Coklat Lucu</title>
  <style>
    body{background:#efebe9;font-family:Arial, sans-serif;display:flex;justify-content:center;align-items:center;height:100vh;}
    .calc{background:#d7ccc8;padding:20px;border-radius:15px;box-shadow:0 4px 10px rgba(0,0,0,0.2);}
    h2{color:#4e342e;text-align:center;}
    input,button{padding:8px;margin:5px;border-radius:8px;border:1px solid #8d6e63;}
    button{background:#6d4c41;color:white;border:none;cursor:pointer;}
    .result{margin-top:10px;padding:10px;background:#bcaaa4;border-radius:10px;color:#3e2723;text-align:center;}
  </style>
</head>
<body>
  <div class="calc">
    <h2>🍫 Kalkulator Eval</h2>
    <form method="post">
      <input type="text" name="exp" placeholder="contoh: 2+3*4" required>
      <button type="submit">Hitung!</button>
    </form>

    <?php
    if($_SERVER['REQUEST_METHOD']==='POST'){
      $exp = $_POST['exp'];
      // hanya boleh angka, operator, spasi, titik
      if(preg_match('/^[0-9+\-*\/(). ]+$/',$exp)){
        $hasil = eval("return ($exp);");
        echo "<div class='result'>Hasil: <strong>{$hasil}</strong></div>";
      } else {
        echo "<div class='result'>Ekspresi tidak valid!</div>";
      }
    }
    ?>
  </div>
</body>
</html>
