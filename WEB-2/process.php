<?php
// process.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Files will be saved in the current directory (web-2 folder)
$currentFolder = __DIR__;

// Log file for debugging
$logFile = $currentFolder . '/debug.log';

function writeLog($message) {
    global $logFile;
    file_put_contents($logFile, date('Y-m-d H:i:s') . ' - ' . $message . "\n", FILE_APPEND);
}

writeLog("=== New Request ===");
writeLog("Request method: " . $_SERVER["REQUEST_METHOD"]);
writeLog("POST data: " . print_r($_POST, true));

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // Sanitize input data
        $data = [
            'timestamp' => date('Y-m-d H:i:s'),
            'fullName' => htmlspecialchars(trim($_POST['fullName'] ?? '')),
            'email' => htmlspecialchars(trim($_POST['email'] ?? '')),
            'phone' => htmlspecialchars(trim($_POST['phone'] ?? '')),
            'dob' => htmlspecialchars(trim($_POST['dob'] ?? '')),
            'gender' => htmlspecialchars(trim($_POST['gender'] ?? '')),
            'address' => htmlspecialchars(trim($_POST['address'] ?? '')),
            'country' => htmlspecialchars(trim($_POST['country'] ?? '')),
            'course' => htmlspecialchars(trim($_POST['course'] ?? '')),
            'interests' => htmlspecialchars(trim($_POST['interests'] ?? '')),
            'comments' => htmlspecialchars(trim($_POST['comments'] ?? ''))
        ];
        
        writeLog("Data sanitized successfully");
        
        // Generate unique filename for individual JSON file
        $jsonFilename = 'registration_' . date('Ymd_His') . '_' . uniqid() . '.json';
        $jsonPath = $currentFolder . '/' . $jsonFilename;
        
        writeLog("Attempting to save JSON to: $jsonPath");
        
        // Save as JSON file
        $jsonData = json_encode($data, JSON_PRETTY_PRINT);
        if (file_put_contents($jsonPath, $jsonData) === false) {
            throw new Exception('Failed to write JSON file');
        }
        writeLog("JSON file saved: $jsonFilename");
        
        // Also append to a master CSV file
        $csvFile = $currentFolder . '/all_registrations.csv';
        $isNewFile = !file_exists($csvFile);
        
        writeLog("Opening CSV file: $csvFile (New: " . ($isNewFile ? 'Yes' : 'No') . ")");
        
        $fp = fopen($csvFile, 'a');
        if ($fp === false) {
            throw new Exception('Failed to open CSV file');
        }
        
        // Add headers if new file
        if ($isNewFile) {
            fputcsv($fp, array_keys($data));
            writeLog("CSV headers added");
        }
        
        // Add data row
        fputcsv($fp, $data);
        fclose($fp);
        writeLog("CSV data appended");
        
        // Success response
        $response = [
            'status' => 'success',
            'message' => 'Registration saved successfully',
            'filename' => $jsonFilename,
            'csvFile' => 'all_registrations.csv'
        ];
        
        writeLog("Success! Response: " . json_encode($response));
        echo json_encode($response);
        
    } catch (Exception $e) {
        $errorMsg = 'Error: ' . $e->getMessage();
        writeLog("ERROR: $errorMsg");
        writeLog("Stack trace: " . $e->getTraceAsString());
        
        http_response_code(500);
        echo json_encode([
            'status' => 'error',
            'message' => $errorMsg
        ]);
    }
} else {
    writeLog("Invalid request method: " . $_SERVER["REQUEST_METHOD"]);
    http_response_code(405);
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request method. POST required.'
    ]);
}
?>