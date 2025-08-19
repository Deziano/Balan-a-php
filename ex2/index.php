<?php
// Array associativo com frutas e valores por KG
$frutas = [
    "banana" => 5.50,
    "maca" => 7.20,
    "uva" => 12.00,
    "pera" => 9.80
];

$resultado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $frutaEscolhida = $_POST["fruta"];
    $kg = (float) $_POST["kg"];

    if (isset($frutas[$frutaEscolhida])) {
        $precoKg = $frutas[$frutaEscolhida];
        $total = $kg * $precoKg;

        // Verifica desconto
        if ($total > 30) {
            $desconto = $total * 0.12;
            $totalComDesconto = $total - $desconto;
            $resultado = "Total: R$ " . number_format($total, 2) . 
                        "<br>Desconto aplicado: R$ " . number_format($desconto, 2) . 
                        "<br>Total a pagar: R$ " . number_format($totalComDesconto, 2);
        } else {
            $resultado = "Total a pagar: R$ " . number_format($total, 2);
        }
    } else {
        $resultado = "Fruta inválida!";
    }
}
?>

<form method="post">
    <label>Escolha a fruta:</label>
    <select name="fruta">
        <option value="banana">Banana</option>
        <option value="maca">Maçã</option>
        <option value="uva">Uva</option>
        <option value="pera">Pêra</option>
    </select>

    <label>Quantidade (KG):</label>
    <input type="number" step="0.01" name="kg" required>
    
    <button type="submit">Calcular</button>
</form>

<p><?php echo $resultado; ?></p>
