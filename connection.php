<?Php 
    $conn = new mysqli('localhost', 'root', '', 'php_final');

    if($conn->connect_error) {
        die("Connection error :". $conn->connect_error);
    }
?>