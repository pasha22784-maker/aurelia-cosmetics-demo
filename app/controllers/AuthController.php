<?php
/**
 * Universal Authentication Controller (Customers + Support + Staff + Owner)
 */

function auth_login(): void
{
    $existingUser = current_user();
    $error = '';
    $activeMode = $_GET['mode'] ?? 'signin';
    $ownerExists = has_super_admin();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!verify_csrf()) {
            $error = 'Security token expired. Please refresh and try again.';
        } else {
            $email = trim($_POST['email'] ?? '');
            $pass = (string)($_POST['password'] ?? '');
            $res = attempt_login($email, $pass);
            if ($res['ok']) {
                $dest = role_home_route($res['user']);
                set_flash('success', 'Welcome back, ' . $res['user']['name'] . '!');
                redirect($dest);
            } else {
                $error = $res['error'];
            }
        }
    }

    $flash = get_flash();
    require __DIR__ . '/../views/auth/login.php';
}

function auth_register(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('/login?mode=signup');
    }
    if (!verify_csrf()) {
        set_flash('error', 'Invalid security token.');
        redirect('/login?mode=signup');
    }

    $res = register_customer(
        $_POST['name'] ?? '',
        $_POST['email'] ?? '',
        $_POST['phone'] ?? '',
        $_POST['password'] ?? ''
    );

    if (!$res['ok']) {
        set_flash('error', $res['error']);
        redirect('/login?mode=signup');
    }

    set_flash('success', 'Welcome to Aurelia Botanics! 100 Welcome Glow Points added to your wallet.');
    redirect('/account');
}

function auth_setup_owner(): void
{
    if (has_super_admin()) {
        set_flash('error', 'Brand Owner is already registered. Sign in below.');
        redirect('/login');
    }
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('/login?mode=owner');
    }
    if (!verify_csrf()) {
        set_flash('error', 'Invalid security token.');
        redirect('/login?mode=owner');
    }

    $res = register_initial_owner(
        $_POST['name'] ?? '',
        $_POST['email'] ?? '',
        $_POST['phone'] ?? '',
        $_POST['password'] ?? ''
    );
    if (!$res['ok']) {
        set_flash('error', $res['error']);
        redirect('/login?mode=owner');
    }

    set_flash('success', 'Brand Owner account registered! You can now register your staff inside Staff Roles.');
    redirect('/admin/team');
}

function auth_logout(): void
{
    logout_user();
    $next = ($_GET['next'] ?? '') === '/login' ? '/login' : '/';
    set_flash('success', 'Signed out cleanly. You can now sign in with any role.');
    redirect($next);
}
