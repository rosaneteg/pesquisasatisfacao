<?php
 date_default_timezone_set("America/Sao_Paulo");

 if ($_SERVER["REQUEST_METHOD"] !== "POST") {
     header("Location: contato.html");
     exit;
 }

 // Função re
 // sponsável por deixar os dados seguros antes de mostrá-los no HTML.
 // Ela transforma caracteres especiais em códigos HTML, impedindo que o usuário
 // digite tags ou scripts que possam ser interpretados como código pela página.
 function escapar($texto) {
     // ENT_QUOTES protege também aspas simples e aspas duplas.
     // "UTF-8" informa a codificação usada para converter corretamente acentos.
     return htmlspecialchars($texto, ENT_QUOTES, "UTF-8");
 }

 $nome = trim($_POST["nome"] ?? "");
 $cidade = trim($_POST["cidade"] ?? "");
 $estado = trim($_POST["estado"] ?? "");
 $mensagem = trim($_POST["mensagem"] ?? "");

 $estadosValidos = ["AC", "AL", "AP", "AM", "BA", "CE", "DF", "ES", "GO", "MA", "MT", "MS", "MG", "PA", "PB", "PR", "PE", "PI", "RJ", "RN", "RS", "RO", "RR", "SC", "SP", "SE", "TO"];
 $erros = [];

 if (mb_strlen($nome) < 3) {
     $erros[] = "Informe um nome com pelo menos 3 caracteres.";
 }

 if (mb_strlen($cidade) < 2) {
     $erros[] = "Informe sua cidade.";
 }

 if (!in_array($estado, $estadosValidos, true)) {
     $erros[] = "Selecione um estado válido.";
 }

 if (mb_strlen($mensagem) < 10) {
     $erros[] = "Escreva uma mensagem com pelo menos 10 caracteres.";
 } elseif (mb_strlen($mensagem) > 500) {
     $erros[] = "A mensagem pode ter no máximo 500 caracteres.";
 }

 if (count($erros) === 0) {
     $arquivo = __DIR__ . "/contatos.csv";
     $novoArquivo = !file_exists($arquivo);
     $arquivoAberto = fopen($arquivo, "a");

     if ($arquivoAberto) {
         if ($novoArquivo) {
             fputcsv($arquivoAberto, ["Data", "Nome", "Cidade", "Estado", "Mensagem"]);
         }

         fputcsv($arquivoAberto, [date("d/m/Y H:i:s"), $nome, $cidade, $estado, $mensagem]);
         fclose($arquivoAberto);
     }
 }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contato recebido</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navegacao" aria-label="Navegação principal">
        <a href="index.html">Pesquisa</a>
        <a href="contato.html">Contato</a>
    </nav>

    <main class="container">
        <?php if (count($erros) > 0): ?>
            <h1>Revise sua mensagem</h1>
            <ul class="lista-erros">
                <?php foreach ($erros as $erro): ?>
                    <li><?= escapar($erro) ?></li>
                <?php endforeach; ?>
            </ul>
            <a href="contato.html" class="botao link-voltar">Voltar e corrigir</a>
        <?php else: ?>
            <h1>Mensagem enviada!</h1>
            <div class="mensagem-sucesso">
                <strong>Obrigada pelo seu contato, <?= escapar($nome) ?>!</strong>
                <p>Sua mensagem foi registrada com sucesso.</p>
            </div>
            <ul class="resumo">
                <li><strong>Cidade:</strong> <?= escapar($cidade) ?></li>
                <li><strong>Estado:</strong> <?= escapar($estado) ?></li>
                <li><strong>Sua mensagem:</strong><br><?= nl2br(escapar($mensagem)) ?></li>
            </ul>
            <a href="contato.html" class="botao link-voltar">Enviar outra mensagem</a>
        <?php endif; ?>
    </main>
</body>
</html>
