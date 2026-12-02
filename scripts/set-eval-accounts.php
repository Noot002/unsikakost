<?php

$reset = in_array('--reset', $argv ?? [], true);

$accounts = [
    'admin@unsikakost.test' => 'Admin',
    'pemilik1@unsikakost.test' => 'Pemilik 1',
    'pemilik2@unsikakost.test' => 'Pemilik 2',
    'mahasiswa@unsikakost.test' => 'Mahasiswa',
];

$pdo = new PDO(
    'mysql:host=127.0.0.1;port=3306;dbname=unsikakost;charset=utf8mb4',
    'root',
    '',
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION],
);

$chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789';
$rows = [];

foreach ($accounts as $email => $role) {
    $password = 'password';

    if (! $reset) {
        $password = '';
        for ($i = 0; $i < 16; $i++) {
            $password .= $chars[random_int(0, strlen($chars) - 1)];
        }
    }

    $hash = password_hash($password, PASSWORD_BCRYPT);
    $statement = $pdo->prepare('UPDATE users SET password = ? WHERE email = ?');
    $statement->execute([$hash, $email]);

    $rows[] = [$role, $email, $password];
}

if ($reset) {
    echo "Password akun demo dikembalikan ke: password\n";

    exit(0);
}

$lines = [
    '# Akun Evaluasi Sementara',
    '',
    'Dibuat: '.date('d/m/Y H:i'),
    '',
    '| Peran | Email | Password |',
    '|---|---|---|',
];

foreach ($rows as [$role, $email, $password]) {
    $lines[] = "| {$role} | {$email} | {$password} |";
}

$lines[] = '';
$lines[] = 'Jangan bagikan file ini di luar penguji.';
$lines[] = 'Kembalikan password demo dengan: php scripts/set-eval-accounts.php --reset';
$lines[] = 'Hapus file ini setelah evaluasi selesai.';

$path = __DIR__.'/../docs/akun-evaluasi.local.md';
file_put_contents($path, implode("\n", $lines)."\n");

echo "Kredensial evaluasi ditulis ke: {$path}\n";
