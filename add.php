<?php
require_once 'local/php_interface/init.php';

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = getDB();
    $stmt = $db->prepare("INSERT INTO animals (name, species, age, description) VALUES (:name, :species, :age, :description)");
    $stmt->execute([
        ':name' => $_POST['name'] ?? '',
        ':species' => $_POST['species'] ?? '',
        ':age' => (int)($_POST['age'] ?? 0),
        ':description' => $_POST['description'] ?? '',
    ]);
    $msg = 'Животное добавлено!';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title>Добавить — <?= h($CONFIG['name']) ?></title>
<style>
body { font-family: system-ui, sans-serif; max-width: 500px; margin: 40px auto; padding: 20px; background: #f0f4f8; }
.header { background: linear-gradient(135deg, #11998e, #38ef7d); color: white; padding: 24px; border-radius: 12px; margin-bottom: 24px; }
.header h1 { margin: 0; font-size: 20px; }
.form { background: white; padding: 24px; border-radius: 10px; box-shadow: 0 1px 4px rgba(0,0,0,0.08); }
label { display: block; margin-bottom: 4px; font-size: 14px; color: #444; font-weight: 500; }
input, textarea, select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-size: 14px; margin-bottom: 16px; box-sizing: border-box; }
button { background: #667eea; color: white; border: none; padding: 12px 24px; border-radius: 6px; font-size: 14px; cursor: pointer; }
button:hover { background: #5a67d8; }
.back { display: inline-block; margin-top: 16px; color: #667eea; text-decoration: none; font-size: 14px; }
.msg { background: #d1fae5; color: #065f46; padding: 12px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
</style>
</head>
<body>
<div class="header">
    <h1>➕ Добавить животное</h1>
</div>

<div class="form">
    <?php if ($msg): ?><div class="msg"><?= h($msg) ?></div><?php endif; ?>
    <form method="POST">
        <label>Имя</label>
        <input type="text" name="name" required>

        <label>Вид</label>
        <select name="species" required>
            <option value="Кот">Кот</option>
            <option value="Собака">Собака</option>
            <option value="Попугай">Попугай</option>
            <option value="Хомяк">Хомяк</option>
            <option value="Рыбка">Рыбка</option>
        </select>

        <label>Возраст (лет)</label>
        <input type="number" name="age" min="0" max="100" required>

        <label>Описание</label>
        <textarea name="description" rows="3"></textarea>

        <button type="submit">Сохранить</button>
    </form>
    <a href="index.php" class="back">← Назад к списку</a>
</div>
</body>
</html>
