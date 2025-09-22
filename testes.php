<?php
/**
 * CLASSE Testes
 *
 * Espaço para colocar testes de várias partes do compilador.
 *
 * Exemplos de uso incluídos.
 */
class Testes {
    public static function run() {
        echo "Testes de classe Token:\n";
        $token = new Token("ID", "abc", 1);
        echo $token . "\n";

        echo "\nTestes do analisador léxico (AnalisadorLexico):\n";
        $codigo = "var x = 10; if(x > 5) { print(x); }";
        $lexico = new AnalisadorLexico();
        $lexico->analisar($codigo);

        foreach ($lexico->getTokens() as $t) {
            echo $t . "\n";
        }

        if (!empty($lexico->getErros())) {
            echo "Erros encontrados:\n";
            foreach ($lexico->getErros() as $e) {
                echo "  - $e\n";
            }
        } else {
            echo "Nenhum erro léxico encontrado.\n";
        }
    }
}

// Para executar testes, descomente abaixo:
// Testes::run();
?>
    