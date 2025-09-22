<?php
require_once("analisadorLexico.php");
require_once("analisadorSintaticoDescendente.php");
require_once("testes.php");

$codigoFonte = "";
$tokens = [];
$errosLexicos = [];
$errosSintaticos = [];
$resultadoSintatico = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $codigoFonte = $_POST["codigo"] ?? "";

    $lexico = new AnalisadorLexico();
    $lexico->analisar($codigoFonte);
    $tokens = $lexico->getTokens();
    $errosLexicos = $lexico->getErros();

    if (empty($errosLexicos)) {
        $parser = new AnalisadorSintaticoDescendente($lexico);
        $resultadoSintatico = $parser->analisar();
        $errosSintaticos = $parser->getErros();
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Compilador Básico PHP</title>
</head>
<body>
    <h1>Compilador Básico PHP - Analisador Léxico e Sintático Descendente</h1>

    <form method="post">
        <textarea name="codigo" rows="10" cols="60"><?php echo htmlspecialchars($codigoFonte); ?></textarea><br>
        <button type="submit">Analisar</button>
    </form>

    <h2>Tokens Reconhecidos</h2>
    <pre>
<?php
if (!empty($tokens)) {
    foreach ($tokens as $token) {
        echo $token . "\n";
    }
} else {
    echo "Nenhum token reconhecido.";
}
?></pre>

    <h2>Erros Léxicos</h2>
    <pre>
<?php
if (!empty($errosLexicos)) {
    foreach ($errosLexicos as $erro) {
        echo $erro . "\n";
    }
} else {
    echo "Nenhum erro léxico.";
}
?></pre>

    <h2>Erros Sintáticos</h2>
    <pre>
<?php
if ($resultadoSintatico === false) {
    if (!empty($errosSintaticos)) {
        foreach ($errosSintaticos as $erro) {
            echo $erro . "\n";
        }
    } else {
        echo "Erro sintático desconhecido.";
    }
} elseif ($resultadoSintatico === true) {
    echo "Análise sintática concluída com sucesso.";
} else {
    echo "Análise sintática não realizada.";
}
?></pre>

</body>
</html>
