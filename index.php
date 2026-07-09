<?php
require_once 'local/php_interface/init.php';

// Накатываем миграцию
require_once 'local/migrations/001_create_animals.php';

$db = getDB();
$animals = $db->query("SELECT * FROM animals ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title><?= h($CONFIG['name']) ?></title>
<style>
body { font-family: system-ui, sans-serif; max-width: 700px; margin: 40px auto; padding: 20px; background: #f0f4f8; }
.header { background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 24px; border-radius: 12px; margin-bottom: 24px; }
.header h1 { margin: 0; }
.header .env { opacity: 0.8; font-size: 14px; margin-top: 6px; }
.card { background: white; padding: 20px; border-radius: 10px; margin-bottom: 14px; box-shadow: 0 1px 4px rgba(0,0,0,0.08); }
.card h3 { margin: 0 0 6px 0; color: #333; }
.card .meta { color: #888; font-size: 13px; }
.card .desc { color: #555; margin-top: 8px; }
.btn { display: inline-block; background: #667eea; color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-size: 14px; }
.btn:hover { background: #5a67d8; }
.empty { text-align: center; color: #888; padding: 40px; }
</style>
</head>
<body>
<div class="header">
    <h1>🐾 <?= h($CONFIG['name']) ?></h1>
    <div class="env">Окружение: <strong><?= h($env) ?></strong> | База: <?= h($CONFIG['db']) ?></div>
</div>

<a href="add.php" class="btn">+ Добавить животное</a>

<?php if (empty($animals)): ?>
    <div class="empty">Пока нет животных. Добавьте первое!</div>
<?php else: ?>
    <?php foreach ($animals as $a): ?>
    <div class="card">
        <h3><?= h($a['name']) ?> <span style="font-weight:normal; color:#888;">(<?= h($a['species']) ?>)</span></h3>
        <div class="meta">Возраст: <?= (int)$a['age'] ?> лет</div>
        <div class="desc"><?= h($a['description']) ?></div>
    </div>
    <?php endforeach; ?>
<?php endif; ?>
</body>
</html>
