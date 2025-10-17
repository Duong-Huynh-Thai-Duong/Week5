<?php
if (isset($_POST['joketext'])){
    try{
        include 'includes/DatabaseConnection.php';

        // Handle optional image upload
        $imageName = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $tmpName = $_FILES['image']['tmp_name'];
                $origName = basename($_FILES['image']['name']);
                // create a safe unique filename to avoid collisions
                $ext = pathinfo($origName, PATHINFO_EXTENSION);
                $imageName = time() . '_' . bin2hex(random_bytes(6)) . ($ext ? '.' . $ext : '');
                $dest = __DIR__ . '/images/' . $imageName;
                if (!is_dir(__DIR__ . '/images')) {
                    mkdir(__DIR__ . '/images', 0755, true);
                }
                if (!move_uploaded_file($tmpName, $dest)) {
                    throw new Exception('Failed to move uploaded file.');
                }
            } else {
                throw new Exception('File upload error code: ' . $_FILES['image']['error']);
            }
        }

        $sql = 'INSERT INTO joke SET
        joketext = :joketext,
        jokedate = CURDATE(),
        image = :image';
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':joketext', $_POST['joketext']);
        $stmt->bindValue(':image', $imageName);
        $stmt->execute();
        header('location: jokes.php');
        exit;
    }catch (PDOException $e){
        $title = 'An error has occured';
        $output = 'Database error: ' . $e->getMessage();
    }catch (Exception $e) {
        $title = 'An error has occured';
        $output = 'Error: ' . $e->getMessage();
    }
}else{
    $title = 'Add a new joke';
    ob_start();
    include 'templates/addjoke.html.php';
    $output = ob_get_clean();
}
include 'templates/layout.html.php';