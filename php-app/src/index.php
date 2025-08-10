<?php
if (isset($_POST['file'])) {
    $url = $_POST['file'];
    $data = @file_get_contents($url);
    if ($data === false) {
        echo "Failed to get contents from $url";
    } else {
        echo "Result: " . htmlspecialchars($data);
    }
} else {
    echo "Send POST parameter 'file'";
}

