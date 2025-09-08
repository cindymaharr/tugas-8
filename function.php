<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kalkulator Hitam</title>
  <style>
    body{background:#212121;font-family:Arial, sans-serif;display:flex;justify-content:center;align-items:center;height:100vh;color:#fff;}
    .calc{background:#424242;padding:20px;border-radius:12px;text-align:center;}
    input,button{padding:8px;margin:5px;border-radius:6px;border:none;}
    input{width:160px;}
    button{background:#000;color:#fff;cursor:pointer;}
    .result{margin-top:10px;padding:8px;background:#000;color:#fff;border-radius:6px;}
  </style>
</head>
<body>
  <div class="calc">
    <h2> Kalkulator Function</h2>
    <form method="post">
      <input type="text" name="exp" placeholder="contoh: 5*6" required>
      <button type="submit">=</button>
    </form>
    <?php
    if($_SERVER['REQUEST_METHOD']==='POST'){
      $exp = $_POST['exp'];
      if(preg_match('/^[0-9+\-*\/(). ]+$/',$exp)){
        $hasil = eval("return ($exp);");
        echo "<div class='result'>{$hasil}</div>";
      } else {
        echo "<div class='result'>Ekspresi tidak valid!</div>";
      }
    }
    ?>
  </div>
</body>
</html>
