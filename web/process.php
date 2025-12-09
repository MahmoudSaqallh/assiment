<?php
$key = "12345678901234567890123456789012";
$iv  = "1234567890123456";

$plainText = "";
$encryptedText = "";
$decryptedText = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST["encrypt"])) {
        $plainText = $_POST["plain"];
        $encryptedText = openssl_encrypt($plainText, "AES-256-CBC", $key, 0, $iv);

        echo "<h3>النص المُشفّر (Base64):</h3>";
        echo "<div style='background:#eee;padding:10px;width:450px;'>$encryptedText</div>";
    }

    if (isset($_POST["decrypt"])) {
        $encryptedText = $_POST["plain"];
        $decryptedText = openssl_decrypt($encryptedText, "AES-256-CBC", $key, 0, $iv);

        echo "<h3>النص بعد فك التشفير:</h3>";
        echo "<div style='background:#eee;padding:10px;width:450px;'>$decryptedText</div>";
    }

    echo "<br><br><a href='index.html'>⬅ العودة للنموذج</a>";
}
?>
