<?php
/** Klantaccounts: registreren, inloggen en uitloggen. */

const LOGIN_MAX_ATTEMPTS = 5;
const LOGIN_LOCK_SECONDS = 60;

function current_user(): ?array
{
    static $user = false;
    if ($user === false) {
        $user = null;
        if (!empty($_SESSION['user_id'])) {
            $stmt = db()->prepare('SELECT * FROM users WHERE id = ?');
            $stmt->execute([$_SESSION['user_id']]);
            $user = $stmt->fetch() ?: null;
            if (!$user) {
                unset($_SESSION['user_id']);
            }
        }
    }
    return $user;
}

/** Stuurt naar de inlogpagina als niemand is ingelogd. */
function require_login(): array
{
    $user = current_user();
    if (!$user) {
        $_SESSION['intended'] = current_path();
        flash('info', 'Log in om deze pagina te bekijken.');
        redirect('inloggen');
    }
    return $user;
}

function login_user(int $userId): void
{
    session_regenerate_id(true); // voorkomt session fixation
    $_SESSION['user_id'] = $userId;
    unset($_SESSION['login_attempts']);
}

function logout_user(): void
{
    unset($_SESSION['user_id'], $_SESSION['my_orders']);
    session_regenerate_id(true);
}

/** Pad om naartoe te gaan na inloggen (bijv. terug naar afrekenen). */
function take_intended(string $fallback = 'account'): string
{
    $path = safe_path($_SESSION['intended'] ?? '', $fallback) ?: $fallback;
    unset($_SESSION['intended']);
    return $path;
}

function find_user_by_email(string $email): ?array
{
    $stmt = db()->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([mb_strtolower($email)]);
    return $stmt->fetch() ?: null;
}

function create_user(array $data): int
{
    $stmt = db()->prepare('INSERT INTO users (email, password_hash, first_name, last_name) VALUES (?, ?, ?, ?)');
    $stmt->execute([
        mb_strtolower($data['email']),
        password_hash($data['password'], PASSWORD_DEFAULT),
        $data['first_name'],
        $data['last_name'],
    ]);
    return (int) db()->lastInsertId();
}

/** Seconden dat inloggen nog geblokkeerd is na te veel mislukte pogingen. */
function login_locked_for(): int
{
    $attempts = $_SESSION['login_attempts'] ?? ['count' => 0, 'until' => 0];
    return max(0, $attempts['until'] - time());
}

/** @return array|string gebruiker bij succes, anders een foutmelding */
function attempt_login(string $email, string $password): array|string
{
    if ($wait = login_locked_for()) {
        return "Te veel mislukte pogingen. Probeer het over $wait seconden opnieuw.";
    }

    $user = find_user_by_email($email);
    if ($user && password_verify($password, $user['password_hash'])) {
        if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
            db()->prepare('UPDATE users SET password_hash = ? WHERE id = ?')
                ->execute([password_hash($password, PASSWORD_DEFAULT), $user['id']]);
        }
        login_user((int) $user['id']);
        return $user;
    }

    $attempts = $_SESSION['login_attempts'] ?? ['count' => 0, 'until' => 0];
    $attempts['count']++;
    if ($attempts['count'] >= LOGIN_MAX_ATTEMPTS) {
        $attempts = ['count' => 0, 'until' => time() + LOGIN_LOCK_SECONDS];
    }
    $_SESSION['login_attempts'] = $attempts;
    return 'Het e-mailadres of wachtwoord klopt niet.';
}

function update_user_profile(int $userId, array $data): void
{
    db()->prepare(
        'UPDATE users SET first_name = ?, last_name = ?, phone = ?, street = ?, house_number = ?, postcode = ?, city = ? WHERE id = ?'
    )->execute([
        $data['first_name'], $data['last_name'], $data['phone'] ?: null,
        $data['street'] ?: null, $data['house_number'] ?: null,
        $data['postcode'] ? normalize_postcode($data['postcode']) : null, $data['city'] ?: null,
        $userId,
    ]);
}

function update_user_password(int $userId, string $password): void
{
    db()->prepare('UPDATE users SET password_hash = ? WHERE id = ?')
        ->execute([password_hash($password, PASSWORD_DEFAULT), $userId]);
}
