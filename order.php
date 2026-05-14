<!DOCTYPE HTML>
<html lang="pl">
<head>
	<meta charset="utf-8" />
	<title>Podsumowanie zamówienia</title>
</head>
<body>

<?php
	// Pobieranie danych z formularza do zmiennych
	$paczki = $_POST['paczki'];
	$grzebienie = $_POST['grzebienie'];
	
	// Obliczanie sumy zamówienia
	$suma = 0.99 * $paczki + 1.29 * $grzebienie;

	// Wyświetlanie podsumowania za pomocą składni HEREDOC
echo<<<END
	<h2>Podsumowanie zamówienia</h2>
	<table border="1" cellpadding="10" cellspacing="0">
	<tr>
		<td>Pączek (0.99PLN/szt)</td> <td>$paczki</td>
	</tr>
	<tr>
		<td>Grzebień (1.29PLN/szt)</td> <td>$grzebienie</td>
	</tr>
	<tr>
		<td>SUMA</td> <td>$suma PLN</td>
	</tr>
	</table>
	<br /><a href="index.php">Powrót do strony głównej</a>
END;

?>

</body>
</html>