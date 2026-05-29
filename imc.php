<?php 
$genero = ''; 
$peso = ''; 
$altura = ''; 
$msg = 'Aguardando dados...'; 
$imc = 0; 

if($_SERVER['REQUEST_METHOD'] == 'POST'){ 
    $genero = $_POST['genero']; 
    $peso = $_POST['peso']; 
    $altura = $_POST['altura']; 
    
    if(empty($genero) || empty($peso) || empty($altura)){ 
        $msg = 'Preencha todos os dados!'; 
    } else { 
        $imc = $peso / ($altura * $altura); 
        
        if ($imc >= 18.5 && $imc <= 24.9) { 
            $msg = 'Saudável'; 
        } elseif($imc >= 25 && $imc <= 29.9){ 
            $msg = 'Cuidado, você está um pouco acima do peso!'; 
        } elseif($imc >= 30){ 
            $msg = 'IMC extremamente alto, procure ajuda!'; 
        } else { 
            $msg = 'IMC baixo, procure ajuda!'; 
        } 
    } 
} 
?>
<!DOCTYPE html> 
<html lang="pt-BR"> 
<head> 
  <meta charset="UTF-8"> 
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes"> 
  <title>Calculadora de IMC | Saúde em Dia</title> 
  <style> 
    * { margin: 0; padding: 0; box-sizing: border-box; } 
    
    body { 
      background-color: #000; 
      font-family: 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; 
      min-height: 100vh; 
      display: flex; 
      align-items: center; 
      justify-content: center; 
      padding: 20px; 
    } 

    .card { 
      background: linear-gradient(145deg, #004e92, #003366); 
      background-color: #004e92; 
      border-radius: 48px; 
      box-shadow: 0 25px 45px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(0, 115, 135, 0.3); 
      padding: 40px 35px; 
      width: 100%; 
      max-width: 550px; 
      display: flex; 
      flex-direction: column; 
      align-items: center; 
      justify-content: center; 
    } 

    .card h1 { 
      text-align: center; 
      font-size: 2rem; 
      letter-spacing: -0.5px; 
      color: white; 
      text-shadow: 0 2px 5px rgba(0,0,0,0.3); 
      margin-bottom: 25px; 
      font-weight: 700; 
      width: 100%; 
    } 

    .form { 
      background-color: #000000; 
      padding: 28px 30px 35px; 
      border-radius: 36px; 
      box-shadow: inset 0 1px 3px rgba(255,255,255,0.05), 0 8px 20px rgba(0,0,0,0.4); 
      width: 100%; 
    } 

    .campo-grupo { 
      display: flex; 
      flex-direction: column; 
      margin-bottom: 28px; 
    } 

    .campo-grupo label { 
      font-weight: 700; 
      color: #ff3a3a; 
      margin-bottom: 8px; 
      font-size: 1rem; 
      letter-spacing: 0.3px; 
    } 

    .campo-grupo input { 
      border: none; 
      border-bottom: 2px solid #2c2c2c; 
      padding: 10px 0 6px; 
      font-size: 1.35rem; 
      font-weight: 500; 
      color: #3b82f6; 
      width: 100%; 
      outline: none; 
      background: transparent; 
    } 

    .campo-grupo input:focus { 
      border-bottom-color: #00b4d8; 
      color: #5dade2; 
    } 

    .gender { 
      margin: 20px 0 15px 0; 
      padding: 12px 0 8px; 
      border-top: 1px solid #1f1f1f; 
      border-bottom: 1px solid #1f1f1f; 
    } 

    .gender h3 { 
      color: #ff5e5e; 
      font-size: 1.1rem; 
      font-weight: 600; 
      margin-bottom: 16px; 
      letter-spacing: -0.2px; 
      display: flex; 
      align-items: center; 
      gap: 8px; 
    } 

    .gender h3::before { 
      content: "⚥"; 
      font-size: 1.3rem; 
      opacity: 0.9; 
    } 

    .radio-group { 
      display: flex; 
      gap: 32px; 
      align-items: center; 
      flex-wrap: wrap; 
    } 

    .radio-group div { 
      display: flex; 
      align-items: center; 
      gap: 8px; 
      cursor: pointer; 
    } 

    .radio-group input[type="radio"] { 
      accent-color: #ff5e5e; 
      width: 18px; 
      height: 18px; 
      cursor: pointer; 
    } 

    .radio-group label { 
      color: #e0e0e0; 
      font-weight: 500; 
      font-size: 1rem; 
      cursor: pointer; 
    } 

    .bot { 
      margin: 35px auto 10px; 
      width: 180px; 
    } 

    .bot input[type="submit"] { 
      width: 100%; 
      height: 52px; 
      background: linear-gradient(95deg, #007387, #0096b3); 
      color: white; 
      border: none; 
      border-radius: 40px; 
      font-size: 1.1rem; 
      font-weight: bold; 
      letter-spacing: 0.8px; 
      cursor: pointer; 
      box-shadow: 0 5px 12px rgba(0,115,135,0.3); 
    } 

    .resultado-area { 
      margin-top: 28px; 
      background: #0b0b0b; 
      border-radius: 28px; 
      padding: 16px 18px; 
      text-align: center; 
      border-left: 4px solid #007387; 
      width: 100%; 
    } 

    .imc-valor { 
      font-size: 2.2rem; 
      font-weight: 800; 
      color: #5dade2; 
      line-height: 1.2; 
    } 

    .classificacao { 
      font-size: 1.2rem; 
      font-weight: 600; 
      margin-top: 10px; 
      color: #2ecc71; 
    } 

    .dica-saude { 
      font-size: 0.85rem; 
      color: #aaa; 
      margin-top: 12px; 
      border-top: 1px solid #222; 
      padding-top: 10px; 
    } 

    hr { 
      border: 0; 
      border-top: 1px solid #1e2a2e; 
      margin: 8px 0; 
    } 

    @media (max-width: 550px) { 
      .card { padding: 20px 18px 30px; } 
      .form { padding: 22px 20px 28px; } 
      .card h1 { font-size: 1.7rem; } 
      .bot { width: 100%; } 
    } 
  </style> 
</head> 
<body> 
  <div class="card"> 
    <h1>📊 Calculadora de IMC</h1> 
    <form method="post" class="form" id="imcForm"> 
      <div class="campo-grupo"> 
        <label for="peso">⚖️ Peso (kg)</label> 
        <input type="number" id="peso" name="peso" step="0.1" value="" placeholder="ex: 70.5" required> 
      </div> 
      <div class="campo-grupo"> 
        <label for="altura">📏 Altura (m)</label> 
        <input type="number" id="altura" name="altura" step="0.01" value="" placeholder="ex: 1.75" required> 
      </div> 
      <section class="gender"> 
        <h3>Gênero (referência)</h3> 
        <div class="radio-group"> 
          <div> 
            <input type="radio" id="homem" name="genero" value="Masculino" checked> 
            <label for="homem">👨 Homem</label> 
          </div> 
          <div> 
            <input type="radio" id="mulher" name="genero" value="Feminino"> 
            <label for="mulher">👩 Mulher</label> 
          </div> 
        </div> 
      </section> 
      <div class="bot"> 
        <input type="submit" value="Calcular IMC"> 
      </div> 
    </form> 
    <div class="resultado-area"> 
      <!-- Exibe o valor do IMC formatado com uma casa decimal -->
      <div class="imc-valor">IMC: <?php echo $imc > 0 ? round($imc, 2) : '--'; ?></div> 
      <div class="classificacao">Status</div> 
      <hr> 
      <div style="font-size: 0.9rem; color: #bbb;">📌 Gênero: <?php echo $genero ?> Masculino</div> 
      <div class="dica-saude"><?php echo $msg; ?></div> 
    </div> 
  </div> 
</body> 
</html>
