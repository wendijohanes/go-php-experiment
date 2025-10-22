<?php
    // Read JSON data passed from Go via STDIN
    $input = file_get_contents("php://stdin");
    $data = json_decode($input, true);
    ?>
    <!DOCTYPE html>
    <html>
    <head>
    <title>Go + PHP Template Demo</title>
    </head>
    <body>
    <h1>Hello, <?= htmlspecialchars($data['username']) ?>!</h1>
    <p>Your lucky number is <?= htmlspecialchars($data['lucky_number']) ?>.</p>
    </body>
    </html>
