<?php
// Si venimos “de cero”, que existan $old_field y $errors vacíos:
$old_field = isset($old_field) ? $old_field : [];
$errors = isset($errors) ? $errors : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sociograma</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body class="container">