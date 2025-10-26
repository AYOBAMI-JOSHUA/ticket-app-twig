<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Your existing code continues here...
require_once 'vendor/autoload.php';
// ... rest of your code
require_once 'vendor/autoload.php';

session_start();

// Initialize Twig
$loader = new \Twig\Loader\FilesystemLoader(__DIR__ . '/src/pages');
$twig = new \Twig\Environment($loader);

// Add global variables to Twig for base path
$twig->addGlobal('base_url', 'http://' . $_SERVER['HTTP_HOST']);

// Simple routing
$path = $_SERVER['REQUEST_URI'] ?? '/';
$path = parse_url($path, PHP_URL_PATH);

// Authentication check function
function isAuthenticated() {
    return isset($_SESSION['ticketapp_session']);
}

// Routes
switch ($path) {
    case '/':
        echo $twig->render('landing.html.twig');
        break;
        
    case '/auth/login':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            
            if ($email === 'swift@gamil.com' && $password === 'swift123') {
                $_SESSION['ticketapp_session'] = ['token' => 'mock-token', 'user' => ['email' => $email]];
                header('Location: /dashboard');
                exit;
            } else {
                echo $twig->render('auth.html.twig', [
                    'error' => 'Invalid credentials',
                    'isLogin' => true
                ]);
                exit;
            }
        } else {
            echo $twig->render('auth.html.twig', ['isLogin' => true]);
        }
        break;
        
    case '/auth/signup':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            
            if ($email && $password) {
                $_SESSION['ticketapp_session'] = ['token' => 'mock-token', 'user' => ['email' => $email]];
                header('Location: /dashboard');
                exit;
            } else {
                echo $twig->render('auth.html.twig', [
                    'error' => 'Email and password required',
                    'isLogin' => false
                ]);
                exit;
            }
        } else {
            echo $twig->render('auth.html.twig', ['isLogin' => false]);
        }
        break;
        
    case '/dashboard':
        if (!isAuthenticated()) {
            header('Location: /auth/login');
            exit;
        }
        
        $tickets = $_SESSION['tickets'] ?? [];
        $stats = [
            'total' => count($tickets),
            'open' => count(array_filter($tickets, fn($t) => $t['status'] === 'open')),
            'in_progress' => count(array_filter($tickets, fn($t) => $t['status'] === 'in_progress')),
            'closed' => count(array_filter($tickets, fn($t) => $t['status'] === 'closed'))
        ];
        
        echo $twig->render('dashboard.html.twig', ['stats' => $stats]);
        break;
        
    case '/tickets':
        if (!isAuthenticated()) {
            header('Location: /auth/login');
            exit;
        }
        
        $tickets = $_SESSION['tickets'] ?? [];
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            
            if ($action === 'create') {
                $newTicket = [
                    'id' => uniqid(),
                    'title' => $_POST['title'] ?? '',
                    'status' => $_POST['status'] ?? 'open',
                    'description' => $_POST['description'] ?? '',
                    'createdAt' => time()
                ];
                
                $tickets[] = $newTicket;
                $_SESSION['tickets'] = $tickets;
                header('Location: /tickets?success=created');
                exit;
            } elseif ($action === 'delete') {
                $ticketId = $_POST['ticket_id'] ?? '';
                $tickets = array_filter($tickets, fn($t) => $t['id'] !== $ticketId);
                $_SESSION['tickets'] = array_values($tickets);
                header('Location: /tickets?success=deleted');
                exit;
            }
        }
        
        echo $twig->render('tickets.html.twig', [
            'tickets' => $tickets,
            'success' => $_GET['success'] ?? null
        ]);
        break;
        
    case '/logout':
        session_destroy();
        header('Location: /');
        exit;
        
    default:
        header('Location: /');
        exit;
}