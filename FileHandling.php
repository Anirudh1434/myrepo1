<html>
<head>
    <title>Reads data from one file and write into another file in PHP</title>
</head>
<body>

<?php
$filename = "my_file.txt";
$file_handle_write = fopen($filename, "w");
if ($file_handle_write) {
    $content_to_write = "Hello, this is a test line.\n";
    $content_to_write .= "This is the second line.";

    // Write the content to the file
    fwrite($file_handle_write, $content_to_write);

    // Close the file handle
    fclose($file_handle_write);
    echo "Content successfully written to '$filename'.\n<br>";
} else {
    echo "Error: Unable to open '$filename' for writing.\n<br>";
}
$file_handle_read = fopen($filename, "r");
if ($file_handle_read) {
    $read_content = fread($file_handle_read, filesize($filename));
    fclose($file_handle_read);

    echo "\nContent read from '$filename':\n<br>";
    echo $read_content;
} else {
    echo "Error: Unable to open '$filename' for reading.\n";
}

    $fname = "my_file.txt";
    $fptr = fopen($fname, "r");
    $content=fread($fptr,filesize($fname));
    $fptw = fopen("file2.txt", "w");
    fwrite($fptw,$content);
    echo "<strong><br>The content copied in file2 is:</strong> <br>". $content;
    fclose($fptr);
    fclose($fptw);
?>
</body>
</html> 
