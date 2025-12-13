<?php
    // Check if 'uid' exists in the POST request
    if (isset($_POST["uid"])) {
        // Retrieve the UID result from POST request
        $UIDresult = $_POST["uid"];

        // Write the UID to UIDContainer.php
        $Write = "<?php $" . "UIDresult='" . $UIDresult . "'; " . "echo $" . "UIDresult;" . " ?>";
        file_put_contents('UIDContainer.php', $Write);
    } 
?>
