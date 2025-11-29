<?php
// Temporary file to check server disk space and limits
echo "<h2>Server Disk Information</h2>";

// Check disk space
$bytes = disk_free_space(".");
$si_prefix = array( 'B', 'KB', 'MB', 'GB', 'TB', 'EB', 'ZB', 'YB' );
$base = 1024;
$class = min((int)log($bytes , $base) , count($si_prefix) - 1);
echo "Free disk space: " . sprintf('%1.2f' , $bytes / pow($base,$class)) . ' ' . $si_prefix[$class] . "<br>";

$total_bytes = disk_total_space(".");
$class_total = min((int)log($total_bytes , $base) , count($si_prefix) - 1);
echo "Total disk space: " . sprintf('%1.2f' , $total_bytes / pow($base,$class_total)) . ' ' . $si_prefix[$class_total] . "<br>";

// Check current directory
echo "<br><h3>Current Directory:</h3>";
echo "Current path: " . getcwd() . "<br>";

// List files in current directory
echo "<br><h3>Files in current directory:</h3>";
$files = scandir('.');
foreach($files as $file) {
    if($file != '.' && $file != '..') {
        echo $file . " - " . filesize($file) . " bytes<br>";
    }
}

// Check if we can create a test file
echo "<br><h3>Write Test:</h3>";
try {
    file_put_contents('test_write.txt', 'test');
    echo "✅ Can write files<br>";
    unlink('test_write.txt');
    echo "✅ Can delete files<br>";
} catch (Exception $e) {
    echo "❌ Cannot write files: " . $e->getMessage() . "<br>";
}
?>
