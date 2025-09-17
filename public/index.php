<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Slim\Factory\AppFactory;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

$app = AppFactory::create();

// Add error middleware
$app->addErrorMiddleware(true, true, true);

// Home route with SMTP test form
$app->get('/', function (Request $request, Response $response) {
    $html = file_get_contents(__DIR__ . '/../templates/index.html');
    $response->getBody()->write($html);
    return $response->withHeader('Content-Type', 'text/html');
});

// SMTP test endpoint
$app->post('/test', function (Request $request, Response $response) {
    $data = $request->getParsedBody();

    $result = testSmtp([
        'host' => $data['host'] ?? '',
        'port' => intval($data['port'] ?? 587),
        'use_auth' => isset($data['useAuth']) && $data['useAuth'] === 'on',
        'username' => $data['username'] ?? '',
        'password' => $data['password'] ?? '',
        'encryption' => $data['encryption'] ?? 'tls',
        'from_email' => $data['from_email'] ?? '',
        'from_name' => $data['from_name'] ?? '',
        'to_email' => $data['to_email'] ?? '',
        'subject' => $data['subject'] ?? 'SMTP Test Email',
        'body' => $data['body'] ?? 'This is a test email from SMTP Tester.'
    ]);

    $response->getBody()->write(json_encode($result));
    return $response->withHeader('Content-Type', 'application/json');
});

function testSmtp($config) {
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = $config['host'];
        $mail->Port = $config['port'];

        // Authentication settings
        if ($config['use_auth']) {
            $mail->SMTPAuth = true;
            $mail->Username = $config['username'];
            $mail->Password = $config['password'];
        } else {
            $mail->SMTPAuth = false;
        }

        if ($config['encryption'] === 'ssl') {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        } elseif ($config['encryption'] === 'tls') {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        }

        // Enable debug output
        $mail->SMTPDebug = SMTP::DEBUG_CONNECTION;
        $mail->Debugoutput = function($str, $level) {
            // Capture debug output
        };

        // Recipients
        $mail->setFrom($config['from_email'], $config['from_name']);
        $mail->addAddress($config['to_email']);

        // Content
        $mail->isHTML(false);
        $mail->Subject = $config['subject'];
        $mail->Body = $config['body'];

        $mail->send();

        return [
            'success' => true,
            'message' => 'Email sent successfully!',
            'details' => [
                'host' => $config['host'],
                'port' => $config['port'],
                'encryption' => $config['encryption'],
                'authentication' => $config['use_auth'] ? 'Yes' : 'No',
                'from' => $config['from_email'],
                'to' => $config['to_email']
            ]
        ];

    } catch (Exception $e) {
        return [
            'success' => false,
            'message' => 'Failed to send email: ' . $mail->ErrorInfo,
            'error' => $e->getMessage(),
            'details' => [
                'host' => $config['host'],
                'port' => $config['port'],
                'encryption' => $config['encryption'],
                'authentication' => $config['use_auth'] ? 'Yes' : 'No'
            ]
        ];
    }
}

$app->run();