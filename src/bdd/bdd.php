<?php
$serveur = "localhost";
$nomBDD = "campus";
$utilisateur = "root";
$motDePasse = "";
$dsn = "mysql:host=" . $serveur;
$pdo = new PDO($dsn, $utilisateur, $motDePasse);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);