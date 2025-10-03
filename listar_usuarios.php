<?php
include("conexao.php");

$sql = "SELECT id, nome, email, criado_em FROM usuarios";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<h2>Usuários cadastrados:</h2><ul>";
    while ($row = $result->fetch_assoc()) {
        echo "<li>ID: " . $row["id"]. " | Nome: " . $row["nome"]. " | Email: " . $row["email"]. " | Criado em: " . $row["criado_em"]. "</li>";
    }
    echo "</ul>";
} else {
    echo "Nenhum usuário encontrado.";
}

$conn->close();
?>
