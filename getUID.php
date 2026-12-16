<?php
    // Check if 'uid' exists in the POST request
    if (isset($_POST["uid"])) {
        // Retrieve the UID result from POST request
        // Card UIDs are hex; keep only letters and digits so nothing else can be written into the PHP file
        $UIDresult = substr(preg_replace("/[^A-Za-z0-9]/", "", $_POST["uid"]), 0, 15);

        // Write the UID to UIDContainer.php
        $Write = "<?php $" . "UIDresult='" . $UIDresult . "'; " . "echo $" . "UIDresult;" . " ?>";
        file_put_contents('UIDContainer.php', $Write);
    } 
?>
