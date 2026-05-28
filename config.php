<?php
/**
 * NextGen Software Solutions
 * Configuration File
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'nextgen_db');

// Site Configuration
define('SITE_URL', 'http://localhost/nextgen');
define('SITE_NAME', 'NextGen Software Solutions');
define('SITE_EMAIL', 'hello@nextgen.dev');

// Directories
define('BASE_DIR', __DIR__);
define('VIEWS_DIR', BASE_DIR . '/views');
define('INCLUDES_DIR', BASE_DIR . '/includes');

// Error Reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set timezone
date_default_timezone_set('UTC');

// CORS Headers
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Session Configuration
session_start();
ini_set('session.gc_maxlifetime', 3600);
ini_set('session.cookie_lifetime', 3600);

/**
 * Database Connection Class
 */
class Database {
    private $conn;
    private $host = DB_HOST;
    private $db_name = DB_NAME;
    private $db_user = DB_USER;
    private $db_pass = DB_PASS;

    public function connect() {
        try {
            $this->conn = new mysqli($this->host, $this->db_user, $this->db_pass, $this->db_name);

            if ($this->conn->connect_error) {
                throw new Exception('Connection Error: ' . $this->conn->connect_error);
            }

            $this->conn->set_charset('utf8mb4');
            return $this->conn;
        } catch (Exception $e) {
            echo 'Database Error: ' . $e->getMessage();
            return false;
        }
    }

    public static function getInstance() {
        static $instance = null;
        if ($instance === null) {
            $instance = new self();
            $instance->connect();
        }
        return $instance;
    }
}

/**
 * Response Handler Class
 */
class Response {
    public static function json($data = [], $status = 200, $message = 'Success') {
        header('Content-Type: application/json');
        http_response_code($status);
        
        echo json_encode([
            'status' => $status,
            'message' => $message,
            'data' => $data,
            'timestamp' => date('Y-m-d H:i:s')
        ]);
        exit;
    }

    public static function success($data = [], $message = 'Success') {
        self::json($data, 200, $message);
    }

    public static function error($message = 'Error', $status = 400, $data = []) {
        self::json($data, $status, $message);
    }

    public static function notFound($message = 'Not Found') {
        self::json([], 404, $message);
    }

    public static function unauthorized($message = 'Unauthorized') {
        self::json([], 401, $message);
    }
}

/**
 * Validation Class
 */
class Validator {
    public static function email($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function phone($phone) {
        return preg_match('/^[0-9+\-\s()]{10,}$/', $phone);
    }

    public static function required($value) {
        return !empty(trim($value));
    }

    public static function minLength($value, $min) {
        return strlen(trim($value)) >= $min;
    }

    public static function maxLength($value, $max) {
        return strlen(trim($value)) <= $max;
    }

    public static function validate($data, $rules) {
        $errors = [];

        foreach ($rules as $field => $rule) {
            $value = $data[$field] ?? '';

            if (strpos($rule, 'required') !== false && !self::required($value)) {
                $errors[$field] = ucfirst($field) . ' is required';
                continue;
            }

            if (strpos($rule, 'email') !== false && !self::email($value)) {
                $errors[$field] = 'Invalid email format';
                continue;
            }

            if (strpos($rule, 'phone') !== false && !self::phone($value)) {
                $errors[$field] = 'Invalid phone format';
                continue;
            }

            if (preg_match('/min:(\d+)/', $rule, $matches) && !self::minLength($value, $matches[1])) {
                $errors[$field] = ucfirst($field) . ' must be at least ' . $matches[1] . ' characters';
            }

            if (preg_match('/max:(\d+)/', $rule, $matches) && !self::maxLength($value, $matches[1])) {
                $errors[$field] = ucfirst($field) . ' must not exceed ' . $matches[1] . ' characters';
            }
        }

        return empty($errors) ? true : $errors;
    }
}

/**
 * Security Class
 */
class Security {
    public static function sanitize($input) {
        if (is_array($input)) {
            return array_map([self::class, 'sanitize'], $input);
        }
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }

    public static function hashPassword($password) {
        return password_hash($password, PASSWORD_BCRYPT);
    }

    public static function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }

    public static function generateToken($length = 32) {
        return bin2hex(random_bytes($length / 2));
    }

    public static function escapeString($string) {
        $db = Database::getInstance();
        return $db->connect()->real_escape_string($string);
    }
}

/**
 * Logger Class
 */
class Logger {
    private static $logFile = BASE_DIR . '/logs/app.log';

    public static function log($message, $type = 'INFO') {
        if (!is_dir(dirname(self::$logFile))) {
            mkdir(dirname(self::$logFile), 0755, true);
        }

        $timestamp = date('Y-m-d H:i:s');
        $logMessage = "[$timestamp] [$type] $message" . PHP_EOL;
        file_put_contents(self::$logFile, $logMessage, FILE_APPEND);
    }

    public static function error($message) {
        self::log($message, 'ERROR');
    }

    public static function info($message) {
        self::log($message, 'INFO');
    }

    public static function warning($message) {
        self::log($message, 'WARNING');
    }
}

/**
 * Email Class
 */
class Mailer {
    public static function send($to, $subject, $message, $headers = []) {
        $defaultHeaders = [
            'MIME-Version' => '1.0',
            'Content-Type' => 'text/html; charset=UTF-8',
            'From' => SITE_EMAIL,
        ];

        $allHeaders = array_merge($defaultHeaders, $headers);
        $headerString = '';
        foreach ($allHeaders as $key => $value) {
            $headerString .= $key . ': ' . $value . "\r\n";
        }

        $success = mail($to, $subject, $message, $headerString);

        if ($success) {
            Logger::info("Email sent to $to with subject: $subject");
        } else {
            Logger::error("Failed to send email to $to");
        }

        return $success;
    }

    public static function sendContactForm($data) {
        $to = SITE_EMAIL;
        $subject = "New Inquiry from " . htmlspecialchars($data['name']);
        
        $message = "
            <html>
            <head>
                <style>
                    body { font-family: Arial, sans-serif; color: #333; }
                    .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                    .header { background: #0066ff; color: white; padding: 20px; border-radius: 5px; }
                    .content { padding: 20px; background: #f9fafb; border-radius: 5px; margin-top: 10px; }
                    .field { margin-bottom: 15px; }
                    .label { font-weight: bold; color: #0066ff; }
                    .value { margin-top: 5px; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h2>New Inquiry Received</h2>
                    </div>
                    <div class='content'>
                        <div class='field'>
                            <div class='label'>Name:</div>
                            <div class='value'>" . htmlspecialchars($data['name']) . "</div>
                        </div>
                        <div class='field'>
                            <div class='label'>Email:</div>
                            <div class='value'>" . htmlspecialchars($data['email']) . "</div>
                        </div>
                        <div class='field'>
                            <div class='label'>Phone:</div>
                            <div class='value'>" . htmlspecialchars($data['phone']) . "</div>
                        </div>
                        <div class='field'>
                            <div class='label'>Company:</div>
                            <div class='value'>" . htmlspecialchars($data['company']) . "</div>
                        </div>
                        <div class='field'>
                            <div class='label'>Service:</div>
                            <div class='value'>" . htmlspecialchars($data['service']) . "</div>
                        </div>
                        <div class='field'>
                            <div class='label'>Message:</div>
                            <div class='value'>" . nl2br(htmlspecialchars($data['message'])) . "</div>
                        </div>
                    </div>
                </div>
            </body>
            </html>
        ";

        return self::send($to, $subject, $message);
    }
}

?>