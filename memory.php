<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Extract the name and comments from the POST request
    $name = isset($_POST['name']) ? $_POST['name'] : 'Anonymous';
    $email = isset($_POST['email']) ? $_POST['email'] : 'No Email';
    $message = isset($_POST['message']) ? $_POST['message'] : 'No Mesage';

    // Generate a filename using the current time and the user's IP address
    $filename = 'submissions/' . time() . '_' . $_SERVER['REMOTE_ADDR'] . '.txt';

    // Prepare the content to be saved
    $content = "Name: " . $name . "\r\nEmail: " . $email ."\r\nMessage: " . $message;

    // Ensure the submissions directory exists
    if (!file_exists('submissions')) {
        mkdir('submissions', 0777, true);
    }

    // Save the content to the file
    file_put_contents($filename, $content);
    header('Location: success.htm');
    exit;
} else {
    // Display a message if the form wasn't submitted via POST
    echo "Please submit the form.";
}
?>
