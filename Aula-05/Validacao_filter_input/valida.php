<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $idade = filter_input(INPUT_POST, 'idade', FILTER_VALIDATE_INT);

        if (!$nome) {
        echo "Nome inválido.<br>";
        }
        if (!$email) {
        echo "Email inválido.<br>";
        }
        if (!$idade) {
        echo "Idade inválida.<br>";
        }
        if ($nome && $email && $idade) {
        echo "Todos os dados estão válidos!";
        }
}
?>