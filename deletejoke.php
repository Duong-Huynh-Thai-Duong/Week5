<?php
try{
    include 'includes/DatabaseConnection.php';
    // Fetch the image filename so we can delete the file
    $sql = 'SELECT image FROM joke WHERE id = :id';
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':id', $_POST['id']);
    $stmt->execute();
    $row = $stmt->fetch();
    if ($row && !empty($row['image'])) {
        $file = __DIR__ . '/images/' . $row['image'];
        if (is_file($file)) {
            @unlink($file);
        }
    }

    $sql = 'DELETE FROM joke WHERE id = :id';
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':id', $_POST['id']);
    $stmt->execute();
    header('location: jokes.php');
    }catch (PDOException $e){
    $title = 'An error has occured';
    $output = 'Unable to connect to delete joke: ' . $e->getMessage();
    }
include 'templates/layout.html.php';